<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductModel;
use App\Models\Categories;
use App\Models\ProductAttribute;
use App\Models\ProductDetail;
use Validator;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use ZipArchive;
use Illuminate\Support\Facades\File;
use App\Traits\StoreImageTrait;

class ProductBulkUploadImportController extends Controller
{
    use StoreImageTrait;


    /**
     * Process Excel + ZIP upload (with images)
     */
    public function uploadWithImages(Request $request)
    {
        $uploadId = 'BULK_' . time() . '_' . uniqid();

        $validator = Validator::make($request->all(), [
            'bulk_file' => 'required|file|max:10240',
            'images_zip' => 'nullable|file|mimes:zip|max:102400',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ]);
        }

        try {
            $extractedImages = [];

            // Process ZIP if provided
            if ($request->hasFile('images_zip')) {
                $zipFile = $request->file('images_zip');
                $tempPath = storage_path('app/temp/bulk_upload_' . $uploadId);

                if (!File::exists($tempPath)) {
                    File::makeDirectory($tempPath, 0755, true);
                }

                $zipPath = $zipFile->path();
                $zip = new ZipArchive();

                if ($zip->open($zipPath) === true) {
                    $zip->extractTo($tempPath);
                    $zip->close();

                    $extractedImages = $this->getExtractedImages($tempPath, $uploadId);

                    \Log::info("ZIP FILE UPLOADED", [
                        'total_images_found' => count($extractedImages),
                        'image_names' => array_keys($extractedImages)
                    ]);
                } else {
                    \Log::warning("ZIP FILE - Failed to open");
                }
            } else {
                \Log::info("ZIP FILE - Not uploaded (Excel only)");
            }

            // Process Excel
            $file = $request->file('bulk_file');
            $data = Excel::toArray([], $file);

            if (empty($data[0])) {
                return response()->json(['status' => 0, 'message' => 'File is empty.']);
            }

            $rows = $data[0];
            $headers = array_shift($rows);

            $results = $this->processVariantProductsWithImages($rows, $headers, $extractedImages, $uploadId);
        

            // Cleanup
            if (isset($tempPath) && File::exists($tempPath)) {
                File::deleteDirectory($tempPath);
            }

            return response()->json([
                'status' => 1,
                'message' => "Upload completed. {$results['success']} products imported.",
                'results' => $results
            ]);

        } catch (\Exception $e) {
            Log::error("[$uploadId] Upload error: " . $e->getMessage());
            return response()->json([
                'status' => 0,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }




    /**
     * Process VARIANT products (group by product_name)
     */
    private function processVariantProducts($rows, $headers)
    {
        $success = 0;
        $failed = 0;
        $errors = [];

        // Group rows by product_name
        $productGroups = $this->groupVariantRows($rows, $headers);

        foreach ($productGroups as $productName => $variants) {
            try {
                $variantDataList = [];

                foreach ($variants as $variantInfo) {
                    $productData = $this->mapRowData($variantInfo['row'], $headers);
                    $categoryIds = $this->processCategoryIds($productData['category_ids']);
                    $productData['category_ids_processed'] = $categoryIds;
                    // Note: brand_ids_processed is already set in mapRowData() - no need to override
                    $variantDataList[] = $productData;
                }

                // DETECT PER-PRODUCT: Check if THIS product has variants
                $hasVariants = count($variantDataList) > 1;

                // Also check if any variant has attributes
                if (!$hasVariants) {
                    foreach ($variantDataList as $variantData) {
                        if (!empty($variantData['attribute_ids'])) {
                            $hasVariants = true;
                            break;
                        }
                    }
                }

                // Parse specifications from first variant
                $specifications = $this->parseKeyValuePairs($variantDataList[0]['specifications'] ?? '');
                $specifications_ar = $this->parseKeyValuePairs($variantDataList[0]['specifications_ar'] ?? '');

                $result = $this->createVariantProduct($productName, $variantDataList, $specifications, $specifications_ar, $hasVariants);

                if ($result['success']) {
                    $success++;
                } else {
                    throw new \Exception($result['error'] ?? 'Failed to create variant product');
                }

            } catch (\Exception $e) {
                $failed++;
                $errors[] = "Product '{$productName}': " . $e->getMessage();
            }
        }

        return [
            'success' => $success,
            'failed' => $failed,
            'errors' => $errors
        ];
    }


    /**
     * Process variant products with images
     */
    private function processVariantProductsWithImages($rows, $headers, $extractedImages, $uploadId)
    {
        $success = 0;
        $failed = 0;
        $errors = [];

        $productGroups = $this->groupVariantRows($rows, $headers);

        foreach ($productGroups as $productName => $variants) {
            try {
                $variantDataList = [];
                $featureImage = '';
                $galleryImages = [];

                foreach ($variants as $index => $variantInfo) {
                    $rowNumber = $variantInfo['index'] + 2;
                    $productData = $this->mapRowData($variantInfo['row'], $headers);

                    // Process images ONLY for the FIRST variant (images are shared across all variants)
                    if ($index === 0) {
                        // Feature image (single)
                        if (!empty($productData['feature_image'])) {
                            $imageResult = $this->processProductImages($productData['feature_image'], $extractedImages, $rowNumber, $uploadId, 1);
                            if (!empty($imageResult['uploaded'])) {
                                $featureImage = $imageResult['uploaded'][0];
                            }
                        }

                        // Gallery images (up to 10)
                        if (!empty($productData['gallery_images'])) {
                            $imageResult = $this->processProductImages($productData['gallery_images'], $extractedImages, $rowNumber, $uploadId, 10);
                            $galleryImages = $imageResult['uploaded'];
                        }
                    }

                    $productData['feature_image_processed'] = $featureImage;
                    $productData['gallery_images_processed'] = implode(',', $galleryImages);
                    $productData['processed_images'] = implode(',', $galleryImages); // Variant images
                    $productData['category_ids_processed'] = $this->processCategoryIds($productData['category_ids']);
                    // Note: brand_ids_processed is already set in mapRowData() - no need to override
                    $variantDataList[] = $productData;
                }

                // DETECT PER-PRODUCT: Check if THIS product has variants
                // A product has variants if:
                // 1. Multiple rows with same product name (count > 1), OR
                // 2. Any variant has attributes (attribute_ids not empty)
                $hasVariants = count($variantDataList) > 1;

                // Also check if any variant has attributes
                if (!$hasVariants) {
                    foreach ($variantDataList as $variantData) {
                        if (!empty($variantData['attribute_ids'])) {
                            $hasVariants = true;
                            break;
                        }
                    }
                }

                // LOG 1: What's coming from Excel
                \Log::info("BULK UPLOAD - INCOMING DATA", [
                    'product_name' => $productName,
                    'product_full_descr' => $variantDataList[0]['product_full_descr'] ?? '',
                    'buy_return_policy' => $variantDataList[0]['buy_return_policy'] ?? '',
                    'product_video_url' => $variantDataList[0]['product_video_url (optional)'] ?? '',
                    'product_current_price' => $variantDataList[0]['product_current_price (optional)'] ?? $variantDataList[0]['product_current_price'] ?? '',
                    'product_discounted_price' => $variantDataList[0]['product_discounted_price (optional)'] ?? $variantDataList[0]['product_discounted_price'] ?? '',
                    'product_stock_quantity' => $variantDataList[0]['product_stock_quantity (optional)'] ?? $variantDataList[0]['product_stock_quantity'] ?? '',
                    'product_tags' => $variantDataList[0]['product_tags (comma separated)'] ?? $variantDataList[0]['product_tags'] ?? '',
                    'is_wholesale' => $variantDataList[0]['is_wholesale'] ?? '',
                    'wholesale_quantity' => $variantDataList[0]['wholesale_quantity (required if is_wholesale = 1)'] ?? '',
                    'wholesale_discount_percentage' => $variantDataList[0]['wholesale_discount_percentage (required if is_wholesale = 1)'] ?? '',
                    'feature_image' => $variantDataList[0]['feature_image'] ?? '',
                    'gallery_images' => $variantDataList[0]['gallery_images'] ?? '',
                    'feature_image_processed' => $variantDataList[0]['feature_image_processed'] ?? '',
                    'gallery_images_processed' => $variantDataList[0]['gallery_images_processed'] ?? '',
                    'total_variants' => count($variantDataList),
                    'has_variants' => $hasVariants
                ]);

                // Parse specifications from first variant
                $specifications = $this->parseKeyValuePairs($variantDataList[0]['specifications'] ?? '');
                $specifications_ar = $this->parseKeyValuePairs($variantDataList[0]['specifications_ar'] ?? '');

                $result = $this->createVariantProduct($productName, $variantDataList, $specifications, $specifications_ar, $hasVariants);

                if ($result['success']) {
                    $success++;
                } else {
                    throw new \Exception($result['error'] ?? 'Failed');
                }

            } catch (\Exception $e) {
                $failed++;
                $errors[] = "Product '{$productName}': " . $e->getMessage();
            }
        }

        return [
            'success' => $success,
            'failed' => $failed,
            'errors' => $errors
        ];
    }

    /**
     * Map row data and extract category IDs from dropdown format
     */
    private function mapRowData($row, $headers)
    {
        $data = [];
        foreach ($headers as $index => $header) {
            $cleanHeader = str_replace('*', '', $header);
            // Remove all parenthetical descriptions: (optional), (dropdown), (comma-separated: 1,2,3), etc.
            $cleanHeader = preg_replace('/\s*\([^)]*\)/', '', $cleanHeader);
            $cleanHeader = trim($cleanHeader);
            $data[$cleanHeader] = isset($row[$index]) ? trim($row[$index]) : '';
        }

        // Build category_ids from parent_category_id, subcategory_id, child_category_id
        $categoryIds = [];

        if (!empty($data['parent_category_id'])) {
            if (preg_match('/^(\d+)/', trim($data['parent_category_id']), $matches)) {
                $categoryIds[] = $matches[1];
            }
        }

        if (!empty($data['subcategory_id'])) {
            if (preg_match('/^(\d+)/', trim($data['subcategory_id']), $matches)) {
                $categoryIds[] = $matches[1];
            }
        }

        if (!empty($data['child_category_id'])) {
            if (preg_match('/^(\d+)/', trim($data['child_category_id']), $matches)) {
                $categoryIds[] = $matches[1];
            }
        }

        if (!empty($categoryIds)) {
            $data['category_ids'] = implode(',', $categoryIds);
        }

        // Handle brand_ids separately (supports multiple brands from NEW template)
        // Priority 1: brand_ids column (Column G) - comma-separated: "1,5,12"
        // Priority 2: brand_id_reference column (Column F) - single dropdown value
        // Priority 3: brand_id (legacy/old templates)
        if (!empty($data['brand_ids'])) {
            // NEW TEMPLATE: Parse comma-separated brand IDs: "1,5,12" or "1 - Toyota, 5 - Honda"
            $brandIds = $this->extractMultipleIds($data['brand_ids']);
            $data['brand_ids_processed'] = $brandIds;  // [1, 5, 12]

            \Log::info('Parsed brand_ids from Column G', [
                'input' => $data['brand_ids'],
                'output' => $brandIds
            ]);
        }
        // Backward compatibility: brand_id_reference dropdown (Column F)
        elseif (!empty($data['brand_id_reference'])) {
            $singleBrandId = $this->extractId($data['brand_id_reference']);
            $data['brand_ids_processed'] = $singleBrandId > 0 ? [$singleBrandId] : [];

            \Log::info('Parsed single brand from brand_id_reference (Column F)', [
                'input' => $data['brand_id_reference'],
                'output' => $data['brand_ids_processed']
            ]);
        }
        // Legacy: old templates with brand_id column
        elseif (!empty($data['brand_id'])) {
            $singleBrandId = $this->extractId($data['brand_id']);
            $data['brand_ids_processed'] = $singleBrandId > 0 ? [$singleBrandId] : [];

            \Log::info('Parsed single brand from brand_id (legacy)', [
                'input' => $data['brand_id'],
                'output' => $data['brand_ids_processed']
            ]);
        } else {
            $data['brand_ids_processed'] = [];
        }

        // Extract other dropdown IDs (model, conditions, etc.)
        // These fields use "ID - Name" format
        $dropdownFields = [
            'brand_model_reference',
            'product_condition_id',
            'product_supplier_id',
            'product_manufacturer_id',
            'product_origin_id'
        ];

        foreach ($dropdownFields as $field) {
            if (!empty($data[$field])) {
                $data[$field] = $this->extractId($data[$field]);
            }
        }

        // Process Model Options Data (NEW: With years generation from Excel)
        // Support multiple model IDs from brand_model_ids column (Column H)
        if (!empty($data['model_options_data'])) {
            // Get model IDs from brand_model_ids (Column H) or fallback to brand_model_reference
            $modelIds = [];
            if (!empty($data['brand_model_ids'])) {
                $ids = array_map('trim', explode(',', $data['brand_model_ids']));
                $modelIds = array_filter($ids, function($id) {
                    return is_numeric($id) && $id > 0;
                });
            } elseif (!empty($data['brand_model_reference'])) {
                $modelIds = [$data['brand_model_reference']];
            }

            if (!empty($modelIds)) {
                // Process model options from Excel with years generation
                $data['processed_model_options'] = $this->processModelOptions(
                    $data['model_options_data'],
                    $modelIds  // Pass array of model IDs
                );

                \Log::info('Model options processed from Excel', [
                    'model_ids' => $modelIds,
                    'input' => $data['model_options_data'],
                    'output' => $data['processed_model_options']
                ]);
            }
        } elseif (!empty($data['brand_model_reference']) && is_numeric($data['brand_model_reference'])) {
            // FALLBACK: Auto-fetch ALL model options (old behavior when model_options_data is not provided)
            $modelOptions = \App\Models\ModelOptions::where([
                'model_id' => $data['brand_model_reference'],
                'deleted' => 0,
                'active' => 1
            ])->pluck('option_id')->toArray();

            if (!empty($modelOptions)) {
                $data['model_option_ids'] = implode(',', $modelOptions);
                \Log::info('Auto-fetched model options (fallback)', [
                    'brand_model_reference' => $data['brand_model_reference'],
                    'model_option_ids' => $data['model_option_ids'],
                    'count' => count($modelOptions)
                ]);
            } else {
                $data['model_option_ids'] = '';
                \Log::info('No model options found for brand_model_reference: ' . $data['brand_model_reference']);
            }
        }

        // Process NEW attribute columns: attribute_1_value and attribute_2_value
        // Format: "ID - Value" (e.g., "1 - Red", "5 - Small")
        // Convert to: attribute_ids and attribute_values for backend compatibility
        $attributeIds = [];
        $attributeValues = [];

        // Extract attribute_1_value
        if (!empty($data['attribute_1_value (color)']) || !empty($data['attribute_1_value'])) {
            $attr1Value = $data['attribute_1_value (color)'] ?? $data['attribute_1_value'] ?? '';
            $attr1ValueId = $this->extractId($attr1Value);

            if ($attr1ValueId > 0) {
                // Get attribute_id from attribute_values table
                $attrInfo = DB::table('product_attribute_values')
                    ->where('attribute_values_id', $attr1ValueId)
                    ->first();

                if ($attrInfo) {
                    $attributeIds[] = $attrInfo->attribute_id;
                    $attributeValues[] = $attr1ValueId;
                }
            }
        }

        // Extract attribute_2_value
        if (!empty($data['attribute_2_value (size)']) || !empty($data['attribute_2_value'])) {
            $attr2Value = $data['attribute_2_value (size)'] ?? $data['attribute_2_value'] ?? '';
            $attr2ValueId = $this->extractId($attr2Value);

            if ($attr2ValueId > 0) {
                // Get attribute_id from attribute_values table
                $attrInfo = DB::table('product_attribute_values')
                    ->where('attribute_values_id', $attr2ValueId)
                    ->first();

                if ($attrInfo) {
                    $attributeIds[] = $attrInfo->attribute_id;
                    $attributeValues[] = $attr2ValueId;
                }
            }
        }

        // Build attribute_ids and attribute_values strings for backend
        if (!empty($attributeIds) && !empty($attributeValues)) {
            $data['attribute_ids'] = implode(',', $attributeIds);
            $data['attribute_values'] = implode(',', $attributeValues);
        }

        // Process feature_image and gallery_images
        // Separate columns in new template
        if (isset($data['feature_image'])) {
            $data['feature_image'] = trim($data['feature_image']);
        }

        if (isset($data['gallery_images'])) {
            $data['gallery_images'] = trim($data['gallery_images']);
        }


        return $data;
    }

    /**
     * Extract ID from format "ID - Name"
     */
    private function extractId($value)
    {
        if (empty($value)) {
            return 0;
        }

        // Extract ID from formats like:
        // "5 - Brand Name"
        // "10 - Model Name"
        if (preg_match('/^(\d+)\s*-/', trim($value), $matches)) {
            return (int)$matches[1];
        }

        // If just a number
        if (is_numeric(trim($value))) {
            return (int)trim($value);
        }

        return 0;
    }

    /**
     * Extract multiple IDs from comma-separated format
     * Supports: "1,2,3" or "1 - Brand A, 2 - Brand B, 3 - Brand C"
     *
     * @param string $value Comma-separated IDs or "ID - Name" pairs
     * @return array Array of integer IDs
     */
    private function extractMultipleIds($value)
    {
        if (empty($value)) {
            return [];
        }

        $ids = [];
        $parts = array_map('trim', explode(',', $value));

        foreach ($parts as $part) {
            // Extract ID from "5 - Brand Name" format
            if (preg_match('/^(\d+)\s*-/', trim($part), $matches)) {
                $ids[] = (int)$matches[1];
            }
            // Or just a plain number
            elseif (is_numeric(trim($part))) {
                $ids[] = (int)trim($part);
            }
        }

        // Remove duplicates and filter zeros
        $ids = array_unique($ids);
        $ids = array_filter($ids, function($id) {
            return $id > 0;
        });

        return array_values($ids);
    }

    /**
     * Group variant rows by product name
     */
    private function groupVariantRows($rows, $headers)
    {
        $groups = [];
        $headerMap = array_flip($headers);

        foreach ($rows as $index => $row) {
            $productName = trim($row[$headerMap['product_name*'] ?? $headerMap['product_name'] ?? 0] ?? '');
            if (!empty($productName)) {
                $groups[$productName][] = ['row' => $row, 'index' => $index];
            }
        }

        return $groups;
    }

    /**
     * Process category IDs string
     */
    private function processCategoryIds($categoryIdsString)
    {
        if (empty($categoryIdsString)) {
            return [];
        }

        $ids = array_map('trim', explode(',', $categoryIdsString));
        $ids = array_filter($ids, 'is_numeric');
        $ids = array_map('intval', $ids);

        // Validate IDs exist
        $validIds = Categories::whereIn('id', $ids)->pluck('id')->toArray();

        return $validIds;
    }

    /**
     * Parse key:value pairs - supports JSON and pipe-separated formats
     */
    private function parseKeyValuePairs($input)
    {
        $result = [];

        if (empty($input)) {
            return $result;
        }

        $input = trim($input);

        // Try JSON format first: {"Material":"Ceramic","Warranty":"2 Years"}
        if ($input[0] === '{' || $input[0] === '[') {
            $decoded = json_decode($input, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                if (is_array($decoded)) {
                    // Handle object format: {"key":"value"}
                    if (!isset($decoded[0])) {
                        foreach ($decoded as $key => $value) {
                            $result[] = [
                                'title' => $key,
                                'description' => $value
                            ];
                        }
                    } else {
                        // Handle array format: ["Item 1", "Item 2"]
                        foreach ($decoded as $item) {
                            $result[] = [
                                'title' => $item,
                                'description' => ''
                            ];
                        }
                    }
                }
                return $result;
            }
        }

        // Fallback to pipe-separated format: Material:Ceramic|Warranty:2 Years
        $pairs = explode('|', $input);

        foreach ($pairs as $pair) {
            $parts = explode(':', $pair, 2);

            if (count($parts) === 2) {
                $result[] = [
                    'title' => trim($parts[0]),
                    'description' => trim($parts[1])
                ];
            } elseif (count($parts) === 1 && !empty(trim($parts[0]))) {
                $result[] = [
                    'title' => trim($parts[0]),
                    'description' => ''
                ];
            }
        }

        return $result;
    }


    /**
     * Create variant product in database
     */
    private function createVariantProduct($productName, $variantDataList, $specifications, $specifications_ar, $hasVariants)
    {
        DB::beginTransaction();

        try {
            $firstVariant = $variantDataList[0];

            // Validate product_part_number (required and unique)
            $productPartNumber = trim($firstVariant['product_part_number'] ?? '');

            if (empty($productPartNumber)) {
                throw new \Exception('Product Part Number is required');
            }

            // Check if product_part_number already exists
            $existingProduct = DB::table('product')
                ->where('product_part_number', $productPartNumber)
                ->where('product_deleted', 0)
                ->first();

            if ($existingProduct) {
                throw new \Exception("Product Part Number '{$productPartNumber}' already exists. Please use a unique Part Number.");
            }

            // Determine product type based on whether it has variants
            $productType = $hasVariants ? 2 : 1;

            // Insert main product
            // LOG 1: Incoming data from Excel before processing
            \Log::info("BULK UPLOAD - INCOMING DATA FROM EXCEL", [
                'product_name' => $productName,
                'firstVariant_full_data' => $firstVariant,
                'total_variants' => count($variantDataList),
                'has_variants' => $hasVariants,
                'product_type' => $productType
            ]);

            // Extract unique brand_model_ids
            // Priority 1: Use brand_model_ids column (Column H) if provided
            // Priority 2: Extract from processed_model_options
            // Priority 3: Use single brand_model_reference as fallback
            $brandModelIds = [];

            // Priority 1: Check brand_model_ids column (comma-separated IDs like "1,2,3")
            if (!empty($firstVariant['brand_model_ids'])) {
                $ids = array_map('trim', explode(',', $firstVariant['brand_model_ids']));
                $ids = array_filter($ids, function($id) {
                    return is_numeric($id) && $id > 0;
                });
                $brandModelIds = array_map('strval', array_values($ids));

                \Log::info('Using brand_model_ids from Column H', [
                    'input' => $firstVariant['brand_model_ids'],
                    'parsed' => $brandModelIds
                ]);
            }

            // Priority 2: Extract from processed_model_options if Column H is empty
            if (empty($brandModelIds) && !empty($firstVariant['processed_model_options'])) {
                $modelOptions = json_decode($firstVariant['processed_model_options'], true);
                if (is_array($modelOptions)) {
                    foreach ($modelOptions as $option) {
                        if (isset($option['model_id']) && !in_array($option['model_id'], $brandModelIds)) {
                            $brandModelIds[] = (string)$option['model_id'];
                        }
                    }
                }

                \Log::info('Extracted brand_model_ids from processed_model_options', [
                    'brand_model_ids' => $brandModelIds
                ]);
            }

            // Priority 3: Fallback to single brand_model_reference
            if (empty($brandModelIds) && !empty($firstVariant['brand_model_reference'])) {
                $brandModelIds[] = (string)$firstVariant['brand_model_reference'];

                \Log::info('Using fallback brand_model_reference', [
                    'brand_model_reference' => $firstVariant['brand_model_reference']
                ]);
            }

            // Validate and prepare brand IDs
            $brandIdsArray = $firstVariant['brand_ids_processed'] ?? [];

            \Log::info('BULK UPLOAD - BRAND VALIDATION START', [
                'product_name' => $productName,
                'brand_ids_from_excel' => $brandIdsArray,
                'count' => count($brandIdsArray)
            ]);

            if (!empty($brandIdsArray)) {
                // Validate all brand IDs exist in database
                $validBrandIds = DB::table('brands')
                    ->whereIn('id', $brandIdsArray)
                    ->where('deleted', 0)
                    ->where('active', 1)
                    ->pluck('id')
                    ->toArray();

                \Log::info('BULK UPLOAD - BRAND VALIDATION RESULT', [
                    'product_name' => $productName,
                    'requested_brands' => $brandIdsArray,
                    'valid_brands' => $validBrandIds,
                    'invalid_count' => count($brandIdsArray) - count($validBrandIds)
                ]);

                if (count($validBrandIds) !== count($brandIdsArray)) {
                    $invalidBrands = array_diff($brandIdsArray, $validBrandIds);
                    throw new \Exception('Invalid or inactive brand IDs: ' . implode(', ', $invalidBrands));
                }

                // Use validated brand IDs
                $brandIdsArray = array_map('intval', $validBrandIds);
            }

            $productInsert = [
                'product_name' => $productName,
                'product_name_ar' => $firstVariant['product_name_ar'] ?? null,
                'product_part_number' => $firstVariant['product_part_number'] ?? null,
                'product_desc_full' => $firstVariant['product_full_descr'] ?? '',
                'product_desc_full_arabic' => $firstVariant['product_full_descr_ar'] ?? null,
                'buy_return_policy' => $firstVariant['buy_return_policy'] ?? '',
                'buy_return_policy_arabic' => $firstVariant['buy_return_policy_ar'] ?? null,
                'product_video_url' => $firstVariant['product_video_url (optional)'] ?? $firstVariant['product_video_url'] ?? '',
                'product_current_price' => !empty($firstVariant['product_current_price (optional)']) ? $firstVariant['product_current_price (optional)'] : (!empty($firstVariant['product_current_price']) ? $firstVariant['product_current_price'] : null),
                'product_discounted_price' => !empty($firstVariant['product_discounted_price (optional)']) ? $firstVariant['product_discounted_price (optional)'] : (!empty($firstVariant['product_discounted_price']) ? $firstVariant['product_discounted_price'] : null),
                'product_stock_quantity' => !empty($firstVariant['product_stock_quantity (optional)']) ? $firstVariant['product_stock_quantity (optional)'] : (!empty($firstVariant['product_stock_quantity']) ? $firstVariant['product_stock_quantity'] : null),
                'product_tags' => $firstVariant['product_tags (comma separated)'] ?? $firstVariant['product_tags'] ?? null,
                'product_tags_arabic' => $firstVariant['product_tags_arabic (comma separated)'] ?? $firstVariant['product_tags_arabic'] ?? null,
                'product_type' => $productType,
                'product_vender_id' => auth()->id(),
                'product_created_by' => auth()->id(),
                'product_brand_id' => !empty($brandIdsArray) ? json_encode($brandIdsArray) : null,
                'brand_model_id' => !empty($brandModelIds) ? json_encode($brandModelIds) : null,
                'model_option_id' => !empty($firstVariant['processed_model_options']) ? $firstVariant['processed_model_options'] : (!empty($firstVariant['model_option_ids']) ? json_encode(explode(',', $firstVariant['model_option_ids'])) : null),
                'product_condition_id' => $firstVariant['product_condition_id'] ?? null,
                'product_supplier_id' => $firstVariant['product_supplier_id'] ?? null,
                'product_manufacturer_id' => $firstVariant['product_manufacturer_id'] ?? null,
                'product_origin_id' => $firstVariant['product_origin_id'] ?? null,
                'weight' => $firstVariant['product_weight'] ?? null,
                'length' => $firstVariant['product_length'] ?? null,
                'width' => $firstVariant['product_width'] ?? null,
                'height' => $firstVariant['product_height'] ?? null,
                'minimum_order_quantity' => $firstVariant['minimum_order_quantity'] ?? 1,
                'is_wholesale' => !empty($firstVariant['is_wholesale']) ? 1 : 0,
                'wholesale_quantity' => !empty($firstVariant['wholesale_quantity (required if is_wholesale = 1)']) ? $firstVariant['wholesale_quantity (required if is_wholesale = 1)'] : (!empty($firstVariant['wholesale_quantity']) ? $firstVariant['wholesale_quantity'] : null),
                'wholesale_discount_percentage' => !empty($firstVariant['wholesale_discount_percentage (required if is_wholesale = 1)']) ? $firstVariant['wholesale_discount_percentage (required if is_wholesale = 1)'] : (!empty($firstVariant['wholesale_discount_percentage']) ? $firstVariant['wholesale_discount_percentage'] : null),
                'feature_image' => $firstVariant['feature_image_processed'] ?? '',
                'gallery_images' => $firstVariant['gallery_images_processed'] ?? '',
                'created_at' => now(),
                'product_unique_iden' => -1,
                'product_status' => ($firstVariant['active'] ?? 1) ? 1 : 0,
                'product_vendor_status' => 0,
                'product_deleted' => 0,
                'product_variation_type' => 1,
                'product_taxable' => 1,
                'activity_id' => 1,
                'new_arrival' => ($firstVariant['new_arrival'] ?? 0) ? 1 : 0,
            ];

            // LOG 2: Data being sent to database
            \Log::info("BULK UPLOAD - DATA BEING INSERTED TO DATABASE", [
                'product_name' => $productName,
                'product_brand_id' => $productInsert['product_brand_id'],
                'brand_model_id' => $productInsert['brand_model_id'],
                'model_option_id' => $productInsert['model_option_id'],
                'product_type' => $productInsert['product_type'],
                'has_variants' => $hasVariants
            ]);

            $productId = DB::table('product')->insertGetId($productInsert);

            // LOG 3: What was actually saved to database
            $savedProduct = DB::table('product')->where('id', $productId)->first();

            // Decode JSON fields for logging
            $savedBrands = json_decode($savedProduct->product_brand_id ?? '', true);
            $savedModels = json_decode($savedProduct->brand_model_id ?? '', true);
            $savedOptions = json_decode($savedProduct->model_option_id ?? '', true);

            \Log::info("BULK UPLOAD - SAVED TO DATABASE", [
                'product_id' => $productId,
                'product_name' => $savedProduct->product_name ?? '',
                'product_brand_id_raw' => $savedProduct->product_brand_id ?? '',
                'product_brand_id_decoded' => $savedBrands,
                'brand_model_id_raw' => $savedProduct->brand_model_id ?? '',
                'brand_model_id_decoded' => $savedModels,
                'model_option_id_raw' => $savedProduct->model_option_id ?? '',
                'model_option_id_decoded' => $savedOptions,
                'product_desc_full' => substr($savedProduct->product_desc_full ?? '', 0, 50) . '...',
                'buy_return_policy' => substr($savedProduct->buy_return_policy ?? '', 0, 50) . '...',
                'product_video_url' => $savedProduct->product_video_url ?? '',
                'product_current_price' => $savedProduct->product_current_price ?? '',
                'product_discounted_price' => $savedProduct->product_discounted_price ?? '',
                'product_stock_quantity' => $savedProduct->product_stock_quantity ?? '',
                'product_tags' => $savedProduct->product_tags ?? '',
                'is_wholesale' => $savedProduct->is_wholesale ?? '',
                'wholesale_quantity' => $savedProduct->wholesale_quantity ?? '',
                'wholesale_discount_percentage' => $savedProduct->wholesale_discount_percentage ?? '',
                'feature_image' => $savedProduct->feature_image ?? '',
                'gallery_images' => substr($savedProduct->gallery_images ?? '', 0, 100) . '...',
                'product_type' => $savedProduct->product_type ?? '',
                'product_status' => $savedProduct->product_status ?? ''
            ]);

            // Insert categories
            foreach ($firstVariant['category_ids_processed'] as $categoryId) {
                DB::table('product_category')->insert([
                    'product_id' => $productId,
                    'category_id' => $categoryId
                ]);
            }

            // Create variants (always create at least one, even without attributes)
            $variantsCreated = 0;
            \Log::info('BULK UPLOAD - STARTING VARIANT CREATION', [
                'product_id' => $productId,
                'total_variants_to_create' => count($variantDataList)
            ]);

            foreach ($variantDataList as $variantIndex => $variantData) {
                $attributeIds = !empty($variantData['attribute_ids']) ?
                    array_map('trim', explode(',', $variantData['attribute_ids'])) : [];
                $attributeValues = !empty($variantData['attribute_values']) ?
                    array_map('trim', explode(',', $variantData['attribute_values'])) : [];

                // Validate attribute counts only if attributes are provided
                if (!empty($attributeIds) && count($attributeIds) !== count($attributeValues)) {
                    \Log::warning('BULK UPLOAD - VARIANT SKIPPED (attribute mismatch)', [
                        'variant_index' => $variantIndex + 1,
                        'attribute_ids_count' => count($attributeIds),
                        'attribute_values_count' => count($attributeValues)
                    ]);
                    continue; // Skip this variant if attribute mismatch
                }

                // Convert empty strings to 0 for numeric fields
                $regularPrice = isset($variantData['regular_price']) && $variantData['regular_price'] !== '' ? $variantData['regular_price'] : 0;
                $salePrice = isset($variantData['sale_price']) && $variantData['sale_price'] !== '' ? $variantData['sale_price'] : 0;
                $stockQuantity = isset($variantData['stock_quantity']) && $variantData['stock_quantity'] !== '' ? $variantData['stock_quantity'] : 0;

                // LOG: Variant data BEFORE saving
                \Log::info('BULK UPLOAD - VARIANT DATA BEFORE SAVE', [
                    'variant_number' => $variantIndex + 1,
                    'attribute_ids' => $attributeIds,
                    'attribute_values' => $attributeValues,
                    'regular_price' => $regularPrice,
                    'sale_price' => $salePrice,
                    'stock_quantity' => $stockQuantity,
                    'variant_name' => $variantData['variant_name'] ?? '',
                    'processed_images' => $variantData['processed_images'] ?? ''
                ]);

                // Insert variant
                $variantInsert = [
                    'product_id' => $productId,
                    'regular_price' => $regularPrice,
                    'sale_price' => $salePrice,
                    'stock_quantity' => $stockQuantity,
                    'product_desc' => $variantData['variant_name'] ?? '',
                    'image' => $variantData['processed_images'] ?? '',
                    'manage_stock' => 1,
                    'stock_status' => 1,
                    'taxable' => 1,
                    'allow_back_order' => 0
                ];

                $productAttribute = ProductAttribute::create($variantInsert);
                $variantId = $productAttribute->product_attribute_id;

                if ($variantId) {
                    $variantsCreated++;

                    // LOG: Variant saved successfully
                    \Log::info('BULK UPLOAD - VARIANT SAVED TO DATABASE', [
                        'variant_number' => $variantIndex + 1,
                        'product_attribute_id' => $variantId,
                        'product_id' => $productId,
                        'regular_price' => $regularPrice,
                        'sale_price' => $salePrice,
                        'stock_quantity' => $stockQuantity
                    ]);

                    // Create attribute variations ONLY if attributes exist
                    if (!empty($attributeIds) && !empty($attributeValues)) {
                        for ($i = 0; $i < count($attributeIds); $i++) {
                            DB::table('product_variations')->insert([
                                'product_id' => $productId,
                                'product_attribute_id' => $variantId,
                                'attribute_id' => (int)$attributeIds[$i],
                                'attribute_values_id' => (int)$attributeValues[$i]
                            ]);

                            // Get attribute name and value for logging
                            $attrDetails = DB::table('product_attribute_values')
                                ->join('product_attribute', 'product_attribute_values.attribute_id', '=', 'product_attribute.attribute_id')
                                ->where('product_attribute_values.attribute_values_id', (int)$attributeValues[$i])
                                ->select('product_attribute.attribute_name', 'product_attribute_values.attribute_values')
                                ->first();

                            \Log::info('BULK UPLOAD - ATTRIBUTE VARIATION SAVED', [
                                'variant_number' => $variantIndex + 1,
                                'product_attribute_id' => $variantId,
                                'attribute_name' => $attrDetails->attribute_name ?? 'N/A',
                                'attribute_value' => $attrDetails->attribute_values ?? 'N/A',
                                'attribute_id' => (int)$attributeIds[$i],
                                'attribute_values_id' => (int)$attributeValues[$i]
                            ]);
                        }
                    }
                } else {
                    \Log::error('BULK UPLOAD - VARIANT SAVE FAILED', [
                        'variant_number' => $variantIndex + 1,
                        'product_id' => $productId
                    ]);
                }
            }

            // Insert English specifications
            foreach ($specifications as $spec) {
                DB::table('product_specifications')->insert([
                    'product_id' => $productId,
                    'spec_title' => $spec['title'],
                    'spec_descp' => $spec['description'],
                    'spec_title_ar' => null,
                    'spec_descp_ar' => null
                ]);
            }

            // Insert Arabic specifications
            foreach ($specifications_ar as $spec) {
                DB::table('product_specifications')->insert([
                    'product_id' => $productId,
                    'spec_title' => null,
                    'spec_descp' => null,
                    'spec_title_ar' => $spec['title'],
                    'spec_descp_ar' => $spec['description']
                ]);
            }

            DB::commit();

            // LOG 4: Final success summary
            \Log::info("BULK UPLOAD - PRODUCT CREATED SUCCESSFULLY", [
                'product_id' => $productId,
                'product_name' => $productName,
                'brands_count' => count($brandIdsArray),
                'brands' => $brandIdsArray,
                'models_count' => count($brandModelIds),
                'models' => $brandModelIds,
                'categories_count' => count($firstVariant['category_ids_processed']),
                'variants_created' => $variantsCreated,
                'specifications_en_count' => count($specifications),
                'specifications_ar_count' => count($specifications_ar),
                'product_type' => $productType,
                'has_variants' => $hasVariants
            ]);

            return [
                'success' => true,
                'product_id' => $productId,
                'variants_created' => $variantsCreated
            ];

        } catch (\Exception $e) {
            DB::rollback();

            // LOG: Error details for debugging
            \Log::error("BULK UPLOAD - PRODUCT CREATION FAILED", [
                'product_name' => $productName,
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'brands_attempted' => $brandIdsArray ?? [],
                'models_attempted' => $brandModelIds ?? [],
                'variant_count' => count($variantDataList),
                'has_variants' => $hasVariants,
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get extracted images from temp folder
     */
    private function getExtractedImages($path, $uploadId)
    {
        $images = [];
        $files = File::allFiles($path);

        foreach ($files as $file) {
            $extension = strtolower($file->getExtension());
            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $images[$file->getFilename()] = $file->getPathname();
            }
        }

        return $images;
    }

    /**
     * Process product images
     */
    private function processProductImages($imageString, $extractedImages, $rowNumber, $uploadId = 'N/A', $limit = 10)
    {
        $uploaded = [];
        $errors = [];

        $imageNames = array_map('trim', explode(',', $imageString));
        $imageNames = array_slice($imageNames, 0, $limit); // Apply limit

        \Log::info("processProductImages called", [
            'imageString' => $imageString,
            'imageNames_parsed' => $imageNames,
            'extractedImages_keys' => array_keys($extractedImages),
            'extractedImages_count' => count($extractedImages)
        ]);

        foreach ($imageNames as $imageName) {
            if (empty($imageName)) continue;

            \Log::info("Checking image: {$imageName}", [
                'exists_in_zip' => isset($extractedImages[$imageName]) ? 'YES' : 'NO'
            ]);

            if (isset($extractedImages[$imageName])) {
                try {
                    $tempPath = $extractedImages[$imageName];

                    // Create an UploadedFile instance from the extracted file
                    $uploadedFile = new \Illuminate\Http\UploadedFile(
                        $tempPath,
                        $imageName,
                        mime_content_type($tempPath),
                        null,
                        true
                    );

                    // Create a new request with the file
                    $fakeRequest = new Request();
                    $fakeRequest->files->set('bulk_image', $uploadedFile);

                    // Upload to S3 using image_save helper (same as product create)
                    $response = image_save($fakeRequest, config("global.product_image_upload_dir"), 'bulk_image');

                    if ($response['status']) {
                        $uploaded[] = $response['link'];
                        \Log::info("Image uploaded to S3: {$imageName} -> {$response['link']}");
                    } else {
                        \Log::error("Failed to upload to S3: {$imageName}");
                        $errors[] = "Row {$rowNumber}: Failed to upload image {$imageName}";
                    }
                } catch (\Exception $e) {
                    $errors[] = "Row {$rowNumber}: Failed to process image {$imageName}";
                    \Log::error("Exception processing {$imageName}: " . $e->getMessage());
                }
            } else {
                $errors[] = "Row {$rowNumber}: Image not found: {$imageName}";
                \Log::warning("Image not found in ZIP: {$imageName}");
            }
        }

        \Log::info("processProductImages result", [
            'uploaded_count' => count($uploaded),
            'uploaded_files' => $uploaded,
            'errors' => $errors
        ]);

        return [
            'uploaded' => $uploaded,
            'errors' => $errors
        ];
    }

    /**
     * Process Model Options Data from Excel
     * Parses JSON, validates option_ids, and generates years array
     * NOW SUPPORTS MULTIPLE MODEL IDs
     *
     * @param string $modelOptionsData JSON string from Excel column J
     * @param array $brandModelIds Array of selected brand_model_ids (from Column H or extracted from JSON)
     * @return string|null JSON string matching /admin/product/create format or null
     */
    private function processModelOptions($modelOptionsData, $brandModelIds)
    {
        if (empty($modelOptionsData) || empty($brandModelIds)) {
            return null;
        }

        // Ensure brandModelIds is an array
        if (!is_array($brandModelIds)) {
            $brandModelIds = [$brandModelIds];
        }

        try {
            // Clean up the input string to handle common formatting issues
            $cleanedData = trim($modelOptionsData);

            // Remove trailing commas: [{"option_id":"1"}],[{"option_id":"2"}],
            $cleanedData = rtrim($cleanedData, ',');

            // Handle format: [{"option_id":"1"}],[{"option_id":"2"}]
            // Replace ],[  with  ,  to merge multiple arrays into one
            $cleanedData = preg_replace('/\]\s*,\s*\[/', ',', $cleanedData);

            \Log::info('Cleaned model_options_data', [
                'original' => $modelOptionsData,
                'cleaned' => $cleanedData
            ]);

            // Parse JSON from Excel
            $inputData = json_decode($cleanedData, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                \Log::error('Invalid JSON in model_options_data', [
                    'original' => $modelOptionsData,
                    'cleaned' => $cleanedData,
                    'error' => json_last_error_msg()
                ]);
                return null;
            }

            // Ensure it's an array
            if (!is_array($inputData)) {
                return null;
            }

            $processedOptions = [];

            // Process each option from user input
            foreach ($inputData as $option) {
                if (!is_array($option) || empty($option['option_id'])) {
                    continue;
                }

                $optionId = (int)$option['option_id'];

                // Get model_id from the JSON input
                // Each option MUST have its own model_id now
                if (!isset($option['model_id'])) {
                    \Log::warning('Option missing model_id, skipping', [
                        'option' => $option
                    ]);
                    continue;
                }

                $modelId = (int)$option['model_id'];

                // Validate that model_id is in the allowed list
                if (!in_array($modelId, array_map('intval', $brandModelIds))) {
                    \Log::warning('Option has model_id not in brand_model_ids', [
                        'option_model_id' => $modelId,
                        'brand_model_ids' => $brandModelIds
                    ]);
                    continue; // Skip this option
                }

                // Get brand_id from JSON input if provided, otherwise query from database
                $brandId = null;
                if (isset($option['brand_id']) && !empty($option['brand_id'])) {
                    $brandId = (int)$option['brand_id'];
                } else {
                    // Query brand_id from brand_model table
                    $brandIdFromDb = DB::table('brand_model')
                        ->where('id', $modelId)
                        ->where('deleted', 0)
                        ->where('active', 1)
                        ->value('brand_id');

                    if ($brandIdFromDb) {
                        $brandId = (int)$brandIdFromDb;
                    }
                }

                // Validate option_id belongs to the model_id
                $validOptionsForModel = DB::table('model_options')
                    ->where('model_id', $modelId)
                    ->where('option_id', $optionId)
                    ->where('deleted', 0)
                    ->where('active', 1)
                    ->exists();

                if (!$validOptionsForModel) {
                    \Log::warning('Invalid option_id for model', [
                        'option_id' => $optionId,
                        'model_id' => $modelId,
                        'brand_model_ids' => $brandModelIds
                    ]);
                    continue; // Skip invalid option
                }

                $startYear = isset($option['start_year']) ? (int)$option['start_year'] : null;
                $endYear = isset($option['end_year']) ? (int)$option['end_year'] : null;

                // Use years from input if provided, otherwise generate
                if (isset($option['years']) && is_array($option['years'])) {
                    $years = array_map('intval', $option['years']);
                } else {
                    // Generate years array (matching JavaScript logic in brand-scripts.blade.php)
                    $years = $this->generateYearsArray($startYear, $endYear);
                }

                // Build final format matching /admin/product/create
                // IMPORTANT: Include brand_id for frontend restoration logic in brand-scripts.blade.php
                $processedOptions[] = [
                    'option_id' => $optionId,
                    'model_id' => $modelId,
                    'brand_id' => $brandId,
                    'start_year' => $startYear,
                    'end_year' => $endYear,
                    'years' => $years
                ];
            }

            if (empty($processedOptions)) {
                return null;
            }

            // Return JSON string
            $result = json_encode($processedOptions);

            \Log::info('Model options processed successfully', [
                'brand_model_ids' => $brandModelIds,
                'input' => $modelOptionsData,
                'output' => $result,
                'count' => count($processedOptions)
            ]);

            return $result;

        } catch (\Exception $e) {
            \Log::error('Error processing model options', [
                'input' => $modelOptionsData,
                'brand_model_ids' => $brandModelIds,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Generate years array from start_year to end_year (inclusive)
     * Matches the JavaScript logic in brand-scripts.blade.php lines 219-242
     *
     * @param int|null $startYear
     * @param int|null $endYear
     * @return array
     */
    private function generateYearsArray($startYear, $endYear)
    {
        $years = [];

        if ($startYear && $endYear && $startYear <= $endYear) {
            // Generate range from start to end (inclusive)
            for ($year = $startYear; $year <= $endYear; $year++) {
                $years[] = $year;
            }
        } elseif ($startYear && !$endYear) {
            // Only start year provided
            $years[] = $startYear;
        } elseif (!$startYear && $endYear) {
            // Only end year provided
            $years[] = $endYear;
        }

        return $years;
    }
}
