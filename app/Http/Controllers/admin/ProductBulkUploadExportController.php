<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categories;
use App\Models\Brands;
use DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class ProductBulkUploadExportController extends Controller
{
    /**
     * Display bulk upload page with download links
     */
    public function index()
    {
        if(!GetUserPermissions('products_import')){
            return redirect()->to('admin/dashboard');
        }

        $page_heading = "Bulk Product Upload";

        // Get available categories (with Arabic names)
        $categories = Categories::where('deleted', 0)
                               ->where('active', 1)
                               ->orderBy('name')
                               ->get(['id', 'name', 'name_ar', 'parent_id']);

        // Get available brands (with Arabic names)
        $brands = Brands::where(['deleted' => 0, 'active' => 1])
                       ->orderBy('name')
                       ->get(['id', 'name', 'name_ar']);

        $brandCount = $brands->count();

        // Get attributes with their values
        try {
            $attributesData = DB::table('product_attribute')
                ->join('product_attribute_values', 'product_attribute_values.attribute_id', '=', 'product_attribute.attribute_id')
                ->where([
                    'product_attribute.attribute_status' => 1,
                    'product_attribute.is_deleted' => 0,
                    'product_attribute_values.is_deleted' => 0
                ])
                ->select(
                    'product_attribute.attribute_id',
                    'product_attribute.attribute_name',
                    'product_attribute_values.attribute_values_id',
                    'product_attribute_values.attribute_values as attribute_value'
                )
                ->orderBy('product_attribute.attribute_id')
                ->orderBy('product_attribute_values.attribute_values_id')
                ->get();
        } catch (\Exception $e) {
            \Log::error('Bulk Upload - Error fetching attributes: ' . $e->getMessage());
            $attributesData = collect([]);
        }

        // Group attributes by attribute_id
        $attributes = [];
        foreach ($attributesData as $attr) {
            if (!isset($attributes[$attr->attribute_id])) {
                $attributes[$attr->attribute_id] = [
                    'name' => $attr->attribute_name,
                    'values' => []
                ];
            }
            $attributes[$attr->attribute_id]['values'][] = [
                'id' => $attr->attribute_values_id,
                'value' => $attr->attribute_value
            ];
        }

        $categoryHierarchy = $this->buildCategoryHierarchy($categories);

        return view('admin.product.bulk_upload', compact('page_heading', 'categories', 'categoryHierarchy', 'brands', 'brandCount', 'attributes'));
    }

    /**
     * Download mixed template (both single and variant products)
     */
    public function downloadMixedTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Products');

        // Get reference data (with Arabic names)
        $brands = Brands::where(['deleted' => 0, 'active' => 1])->orderBy('name')->get(['id', 'name', 'name_ar']);
        $categories = Categories::where('deleted', 0)->where('active', 1)->orderBy('name')->get(['id', 'name', 'name_ar', 'parent_id']);

        // Get additional data
        $brandModels = DB::table('brand_models')->where('deleted', 0)->where('active', 1)->orderBy('model_name')->get(['model_id as id', 'model_name as name', 'model_name_arabic as name_ar', 'brand_id']);
        $modelOptions = DB::table('model_options')->where('deleted', 0)->where('active', 1)->orderBy('option_name')->get(['option_id as id', 'option_name as name', 'option_name_ar as name_ar', 'model_id']);
        $productConditions = DB::table('product_conditions')->where('deleted', 0)->where('active', 1)->orderBy('name')->get(['id', 'name', 'name_arabic']);
        $productSuppliers = DB::table('product_suppliers')->where('deleted', 0)->where('active', 1)->orderBy('name')->get(['id', 'name', 'name_ar']);
        $productManufacturers = DB::table('product_manufacturers')->where('deleted', 0)->where('active', 1)->orderBy('name')->get(['id', 'name', 'name_ar']);
        $productOrigins = DB::table('product_origins')->where('deleted', 0)->where('active', 1)->orderBy('name')->get(['id', 'name', 'name_arabic']);

        // Get attributes
        try {
            $attributesData = DB::table('product_attribute')
                ->join('product_attribute_values', 'product_attribute_values.attribute_id', '=', 'product_attribute.attribute_id')
                ->where([
                    'product_attribute.attribute_status' => 1,
                    'product_attribute.is_deleted' => 0,
                    'product_attribute_values.is_deleted' => 0
                ])
                ->select(
                    'product_attribute.attribute_id',
                    'product_attribute.attribute_name',
                    'product_attribute_values.attribute_values_id',
                    'product_attribute_values.attribute_values as attribute_value'
                )
                ->orderBy('product_attribute.attribute_id')
                ->orderBy('product_attribute_values.attribute_values_id')
                ->get();
        } catch (\Exception $e) {
            \Log::error('Mixed Template - Error fetching attributes: ' . $e->getMessage());
            $attributesData = collect([]);
        }

        // Set headers (40 columns: A-AN) - With Arabic fields, Model Options support, Multiple Brands
        $headers = [
            'A1' => 'product_name*',
            'B1' => 'product_name_ar*',
            'C1' => 'parent_category_id*',
            'D1' => 'subcategory_id*',
            'E1' => 'child_category_id',
            'F1' => 'brand_id_reference (dropdown)',
            'G1' => 'brand_ids (comma-separated: 1,2,3)',
            'H1' => 'brand_model_reference (dropdown)',
            'I1' => 'brand_model_ids (comma-separated: 1,2,3)',
            'J1' => 'model_options_reference (optional)',
            'K1' => 'model_options_data (optional)',
            'L1' => 'product_part_number*',
            'M1' => 'product_condition_id (optional)',
            'N1' => 'product_supplier_id (optional)',
            'O1' => 'product_manufacturer_id (optional)',
            'P1' => 'product_origin_id (optional)',
            'Q1' => 'product_weight*',
            'R1' => 'product_length*',
            'S1' => 'product_width*',
            'T1' => 'product_height*',
            'U1' => 'product_full_descr',
            'V1' => 'product_full_descr_ar',
            'W1' => 'buy_return_policy',
            'X1' => 'buy_return_policy_ar',
            'Y1' => 'product_video_url (optional)',
            'Z1' => 'attribute_1_value *',
            'AA1' => 'attribute_2_value *',
            'AB1' => 'regular_price*',
            'AC1' => 'sale_price*',
            'AD1' => 'stock_quantity*',
            'AE1' => 'specifications',
            'AF1' => 'specifications_ar',
            'AG1' => 'product_tags (comma separated)',
            'AH1' => 'product_tags_arabic (comma separated)',
            'AI1' => 'active',
            'AJ1' => 'feature_image',
            'AK1' => 'gallery_images',
            'AL1' => 'product_current_price (optional)',
            'AM1' => 'product_discounted_price (optional)',
            'AN1' => 'product_stock_quantity (optional)'
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
            $sheet->getStyle($cell)->getFont()->setBold(true);
        }

        // Add dropdowns
        $this->addDropdownValidations($spreadsheet, $sheet, $categories, $brands, $brandModels, $modelOptions, $productConditions, $productSuppliers, $productManufacturers, $productOrigins, $attributesData);

        // Add sample data
        $this->addSampleData($sheet, $categories, $brands, $brandModels, $productConditions, $productSuppliers, $productManufacturers, $productOrigins);



        // Auto-size columns
        foreach (array_merge(range('A', 'Z'), ['AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN']) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Set main sheet as active
        $spreadsheet->setActiveSheetIndex(0);

        $writer = new Xlsx($spreadsheet);
        $fileName = 'bulk_upload_template_' . date('Y-m-d_H-i-s') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Add dropdown validations to sheet
     */
    private function addDropdownValidations($spreadsheet, $sheet, $categories, $brands, $brandModels, $modelOptions, $productConditions, $productSuppliers, $productManufacturers, $productOrigins, $attributesData)
    {
        // Parent Category dropdown (Column C) - with Arabic names
        if ($categories->where('parent_id', 0)->count() > 0) {
            $parentCatOptions = [];
            foreach ($categories->where('parent_id', 0) as $cat) {
                $displayName = $cat->name;
                if (!empty($cat->name_ar)) {
                    $displayName .= ' (' . $cat->name_ar . ')';
                }
                $parentCatOptions[] = $cat->id . ' - ' . $displayName;
            }
            $validation = $sheet->getCell('C2')->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(false)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setErrorTitle('Invalid Parent Category')->setPromptTitle('Select Parent Category')
                ->setFormula1('"' . implode(',', $parentCatOptions) . '"');
            $sheet->setDataValidation('C2:C1000', clone $validation);
        }

        // Subcategory dropdown (Column D)
        $level2Categories = $categories->filter(function($cat) use ($categories) {
            if ($cat->parent_id == 0) return false;
            $parent = $categories->firstWhere('id', $cat->parent_id);
            return $parent && $parent->parent_id == 0;
        });

        if ($level2Categories->count() > 0) {
            $subCatOptions = [];
            foreach ($level2Categories as $cat) {
                $parent = $categories->firstWhere('id', $cat->parent_id);
                $parentName = $parent ? $parent->name : 'Unknown';

                $displayName = $cat->name;
                if (!empty($cat->name_ar)) {
                    $displayName .= ' (' . $cat->name_ar . ')';
                }
                $subCatOptions[] = $cat->id . ' - ' . $displayName . ' [Parent: ' . $parentName . ']';
            }

            $formula = '"' . implode(',', $subCatOptions) . '"';

            // Use reference sheet if too many subcategories or formula is too long
            if (count($subCatOptions) > 50 || strlen($formula) >= 255) {
                $refSheet = $spreadsheet->createSheet();
                $refSheet->setTitle('SubcategoryRef');

                foreach ($subCatOptions as $index => $option) {
                    $refSheet->setCellValue('A' . ($index + 1), $option);
                }

                $validation = $sheet->getCell('D2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_STOP)
                    ->setAllowBlank(false)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                    ->setErrorTitle('Invalid Subcategory')->setError('Please select a valid subcategory.')
                    ->setPromptTitle('Select Subcategory')->setPrompt('Choose a subcategory from the dropdown.')
                    ->setFormula1('=SubcategoryRef!$A$1:$A$' . count($subCatOptions));

                for ($row = 2; $row <= 1000; $row++) {
                    $sheet->getCell('D' . $row)->setDataValidation(clone $validation);
                }
            } else {
                // Use inline formula if short enough
                $validation = $sheet->getCell('D2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_STOP)
                    ->setAllowBlank(false)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                    ->setErrorTitle('Invalid Subcategory')->setError('Please select a valid subcategory.')
                    ->setPromptTitle('Select Subcategory')->setPrompt('Choose a subcategory from the dropdown.')
                    ->setFormula1($formula);

                for ($row = 2; $row <= 1000; $row++) {
                    $sheet->getCell('D' . $row)->setDataValidation(clone $validation);
                }
            }
        }

        // Child Category dropdown (Column E)
        $level3Categories = $categories->filter(function($cat) use ($categories) {
            if ($cat->parent_id == 0) return false;
            $parent = $categories->firstWhere('id', $cat->parent_id);
            if (!$parent || $parent->parent_id == 0) return false;
            $grandparent = $categories->firstWhere('id', $parent->parent_id);
            return $grandparent && $grandparent->parent_id == 0;
        });

        if ($level3Categories->count() > 0) {
            $childCatOptions = [];
            foreach ($level3Categories as $cat) {
                $parent = $categories->firstWhere('id', $cat->parent_id);
                $grandparent = $parent ? $categories->firstWhere('id', $parent->parent_id) : null;
                $grandparentName = $grandparent ? $grandparent->name : 'Unknown';
                $parentName = $parent ? $parent->name : 'Unknown';

                $displayName = $cat->name;
                if (!empty($cat->name_ar)) {
                    $displayName .= ' (' . $cat->name_ar . ')';
                }
                $childCatOptions[] = $cat->id . ' - ' . $displayName . ' [Path: ' . $grandparentName . ' > ' . $parentName . ']';
            }

            $formula = '"' . implode(',', $childCatOptions) . '"';

            // Use reference sheet if too many child categories or formula is too long
            if (count($childCatOptions) > 50 || strlen($formula) >= 255) {
                $refSheet = $spreadsheet->createSheet();
                $refSheet->setTitle('ChildCategoryRef');

                foreach ($childCatOptions as $index => $option) {
                    $refSheet->setCellValue('A' . ($index + 1), $option);
                }

                $validation = $sheet->getCell('E2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                    ->setAllowBlank(true)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                    ->setErrorTitle('Invalid Child Category')->setError('Please select a valid child category.')
                    ->setPromptTitle('Select Child Category')->setPrompt('Choose a child category (optional).')
                    ->setFormula1('=ChildCategoryRef!$A$1:$A$' . count($childCatOptions));

                for ($row = 2; $row <= 1000; $row++) {
                    $sheet->getCell('E' . $row)->setDataValidation(clone $validation);
                }
            } else {
                // Use inline formula if short enough
                $validation = $sheet->getCell('E2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                    ->setAllowBlank(true)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                    ->setErrorTitle('Invalid Child Category')->setError('Please select a valid child category.')
                    ->setPromptTitle('Select Child Category')->setPrompt('Choose a child category (optional).')
                    ->setFormula1($formula);

                for ($row = 2; $row <= 1000; $row++) {
                    $sheet->getCell('E' . $row)->setDataValidation(clone $validation);
                }
            }
        }

        // Brand Reference dropdown (Column F) - for lookup only, with Arabic names
        if ($brands->count() > 0) {
            $brandOptions = [];
            foreach ($brands as $brand) {
                $displayName = $brand->name;
                if (!empty($brand->name_ar)) {
                    $displayName .= ' (' . $brand->name_ar . ')';
                }
                $brandOptions[] = $brand->id . ' - ' . $displayName;
            }

            $formula = '"' . implode(',', $brandOptions) . '"';
            if (strlen($formula) < 255) {
                $validation = $sheet->getCell('F2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                    ->setAllowBlank(true)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                    ->setErrorTitle('Invalid Brand')->setError('Please select a valid brand.')
                    ->setPromptTitle('Brand Reference')->setPrompt('Select a brand for reference. Then copy its ID to column G.')
                    ->setFormula1($formula);

                for ($row = 2; $row <= 1000; $row++) {
                    $sheet->getCell('F' . $row)->setDataValidation(clone $validation);
                }
            } else {
                // If too many brands, create reference sheet
                $refSheet = $spreadsheet->createSheet();
                $refSheet->setTitle('BrandRef');

                foreach ($brandOptions as $index => $option) {
                    $refSheet->setCellValue('A' . ($index + 1), $option);
                }

                $validation = $sheet->getCell('F2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                    ->setAllowBlank(true)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                    ->setErrorTitle('Invalid Brand')->setError('Please select a valid brand.')
                    ->setPromptTitle('Brand Reference')->setPrompt('Select a brand for reference. Then copy its ID to column G.')
                    ->setFormula1('=BrandRef!$A$1:$A$' . count($brandOptions));

                for ($row = 2; $row <= 1000; $row++) {
                    $sheet->getCell('F' . $row)->setDataValidation(clone $validation);
                }
            }
        }

        // Column G (brand_ids) - No validation, free text input for comma-separated brand IDs
        // Add instructional comment to column G header
        $sheet->getComment('G1')->getText()->createTextRun(
            'Enter comma-separated brand IDs here (e.g., 1,5,12).' . "\n" .
            'Use column F dropdown to find brand IDs, then copy them here.' . "\n" .
            'Multiple brands: 1,5,12 or Single brand: 5'
        );

        // Brand Model dropdown (Column H) - Include brand name and Arabic name
        if ($brandModels->count() > 0) {
            $brandModelOptions = [];
            foreach ($brandModels as $model) {
                // Find brand name
                $brand = $brands->firstWhere('id', $model->brand_id);
                $brandName = $brand ? $brand->name : 'Unknown';

                // Build display name with Arabic
                $displayName = $model->name;
                if (!empty($model->name_ar)) {
                    $displayName .= ' (' . $model->name_ar . ')';
                }

                $brandModelOptions[] = $model->id . ' - ' . $displayName . ' (Brand: ' . $brandName . ')';
            }

            // Use reference sheet if too many models
            if (count($brandModelOptions) > 50 || strlen('"' . implode(',', $brandModelOptions) . '"') >= 255) {
                $refSheet = $spreadsheet->createSheet();
                $refSheet->setTitle('BrandModelRef');

                foreach ($brandModelOptions as $index => $option) {
                    $refSheet->setCellValue('A' . ($index + 1), $option);
                }

                $validation = $sheet->getCell('H2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                    ->setAllowBlank(true)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                    ->setErrorTitle('Invalid Model')->setError('Please select a valid brand model.')
                    ->setPromptTitle('Select Brand Model')->setPrompt('Choose a brand model (reference only, copy IDs to column I).')
                    ->setFormula1('=BrandModelRef!$A$1:$A$' . count($brandModelOptions));

                for ($row = 2; $row <= 1000; $row++) {
                    $sheet->getCell('H' . $row)->setDataValidation(clone $validation);
                }
            } else {
                $formula = '"' . implode(',', $brandModelOptions) . '"';
                $validation = $sheet->getCell('H2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                    ->setAllowBlank(true)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                    ->setErrorTitle('Invalid Model')->setError('Please select a valid brand model.')
                    ->setPromptTitle('Select Brand Model')->setPrompt('Choose a brand model (reference only, copy IDs to column I).')
                    ->setFormula1($formula);

                for ($row = 2; $row <= 1000; $row++) {
                    $sheet->getCell('H' . $row)->setDataValidation(clone $validation);
                }
            }
        }

        // Model Options dropdown (Column J - Reference only) - Include model name and Arabic name
        if ($modelOptions->count() > 0) {
            $optionsList = [];
            foreach ($modelOptions as $option) {
                // Find model name
                $model = $brandModels->firstWhere('id', $option->model_id);
                $modelName = $model ? $model->name : 'Unknown';

                // Build display name with Arabic
                $displayName = $option->name;
                if (!empty($option->name_ar)) {
                    $displayName .= ' (' . $option->name_ar . ')';
                }

                $optionsList[] = $option->id . ' - ' . $displayName . ' (Model: ' . $modelName . ')';
            }

            // Use reference sheet if too many options
            if (count($optionsList) > 50 || strlen('"' . implode(',', $optionsList) . '"') >= 255) {
                $refSheet = $spreadsheet->createSheet();
                $refSheet->setTitle('ModelOptionsRef');

                foreach ($optionsList as $index => $option) {
                    $refSheet->setCellValue('A' . ($index + 1), $option);
                }

                $validation = $sheet->getCell('J2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                    ->setAllowBlank(true)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                    ->setErrorTitle('Invalid Model Option')->setError('Please select a valid model option.')
                    ->setPromptTitle('Select Model Option')->setPrompt('Choose a model option for the selected model.')
                    ->setFormula1('=ModelOptionsRef!$A$1:$A$' . count($optionsList));

                for ($row = 2; $row <= 1000; $row++) {
                    $sheet->getCell('J' . $row)->setDataValidation(clone $validation);
                }
            } else {
                $formula = '"' . implode(',', $optionsList) . '"';
                $validation = $sheet->getCell('J2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                    ->setAllowBlank(true)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                    ->setErrorTitle('Invalid Model Option')->setError('Please select a valid model option.')
                    ->setPromptTitle('Select Model Option')->setPrompt('Choose a model option for the selected model.')
                    ->setFormula1($formula);

                for ($row = 2; $row <= 1000; $row++) {
                    $sheet->getCell('J' . $row)->setDataValidation(clone $validation);
                }
            }
        }

        // Product Condition dropdown (Column M)
        if ($productConditions->count() > 0) {
            $conditionOptions = [];
            foreach ($productConditions as $condition) {
                $displayName = $condition->name;
                if (!empty($condition->name_arabic)) {
                    $displayName .= ' (' . $condition->name_arabic . ')';
                }
                $conditionOptions[] = $condition->id . ' - ' . $displayName;
            }

            $validation = $sheet->getCell('M2')->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(true)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setErrorTitle('Invalid Condition')->setPromptTitle('Select Condition')
                ->setFormula1('"' . implode(',', $conditionOptions) . '"');

            for ($row = 2; $row <= 1000; $row++) {
                $sheet->getCell('M' . $row)->setDataValidation(clone $validation);
            }
        }

        // Product Supplier dropdown (Column N)
        if ($productSuppliers->count() > 0) {
            $supplierOptions = [];
            foreach ($productSuppliers as $supplier) {
                $displayName = $supplier->name;
                if (!empty($supplier->name_ar)) {
                    $displayName .= ' (' . $supplier->name_ar . ')';
                }
                $supplierOptions[] = $supplier->id . ' - ' . $displayName;
            }

            $validation = $sheet->getCell('N2')->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(true)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setErrorTitle('Invalid Supplier')->setPromptTitle('Select Supplier')
                ->setFormula1('"' . implode(',', $supplierOptions) . '"');

            for ($row = 2; $row <= 1000; $row++) {
                $sheet->getCell('N' . $row)->setDataValidation(clone $validation);
            }
        }

        // Product Manufacturer dropdown (Column O)
        if ($productManufacturers->count() > 0) {
            $manufacturerOptions = [];
            foreach ($productManufacturers as $manufacturer) {
                $displayName = $manufacturer->name;
                if (!empty($manufacturer->name_ar)) {
                    $displayName .= ' (' . $manufacturer->name_ar . ')';
                }
                $manufacturerOptions[] = $manufacturer->id . ' - ' . $displayName;
            }

            $validation = $sheet->getCell('O2')->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(true)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setErrorTitle('Invalid Manufacturer')->setPromptTitle('Select Manufacturer')
                ->setFormula1('"' . implode(',', $manufacturerOptions) . '"');

            for ($row = 2; $row <= 1000; $row++) {
                $sheet->getCell('O' . $row)->setDataValidation(clone $validation);
            }
        }

        // Product Origin dropdown (Column P)
        if ($productOrigins->count() > 0) {
            $originOptions = [];
            foreach ($productOrigins as $origin) {
                $displayName = $origin->name;
                if (!empty($origin->name_arabic)) {
                    $displayName .= ' (' . $origin->name_arabic . ')';
                }
                $originOptions[] = $origin->id . ' - ' . $displayName;
            }

            $validation = $sheet->getCell('P2')->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(true)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setErrorTitle('Invalid Origin')->setPromptTitle('Select Origin')
                ->setFormula1('"' . implode(',', $originOptions) . '"');

            for ($row = 2; $row <= 1000; $row++) {
                $sheet->getCell('P' . $row)->setDataValidation(clone $validation);
            }
        }

        // Group attributes by attribute_id to separate Attribute 1 and Attribute 2
        if ($attributesData->count() > 0) {
            $attributeGroups = [];
            foreach ($attributesData as $attr) {
                if (!isset($attributeGroups[$attr->attribute_id])) {
                    $attributeGroups[$attr->attribute_id] = [
                        'name' => $attr->attribute_name,
                        'values' => []
                    ];
                }
                $attributeGroups[$attr->attribute_id]['values'][] = $attr->attribute_values_id . ' - ' . $attr->attribute_value;
            }

            $attributeGroupsList = array_values($attributeGroups);

            // Attribute 1 Value dropdown (Column Z)
            if (isset($attributeGroupsList[0])) {
                $attr1Values = $attributeGroupsList[0]['values'];
                $attr1Name = $attributeGroupsList[0]['name'];

                // Use reference sheet for Attribute 1
                $refSheet1 = $spreadsheet->createSheet();
                $refSheet1->setTitle('Attribute1Values');

                foreach ($attr1Values as $index => $value) {
                    $refSheet1->setCellValue('A' . ($index + 1), $value);
                }

                $validation = $sheet->getCell('Z2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                    ->setAllowBlank(false)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                    ->setErrorTitle('Invalid ' . $attr1Name)->setError('Select a valid ' . $attr1Name)
                    ->setPromptTitle($attr1Name . ' (Attribute 1)')
                    ->setPrompt('Select ' . $attr1Name . ' value')
                    ->setFormula1('=Attribute1Values!$A$1:$A$' . count($attr1Values));

                for ($row = 2; $row <= 1000; $row++) {
                    $sheet->getCell('Z' . $row)->setDataValidation(clone $validation);
                }
            }

            // Attribute 2 Value dropdown (Column AA)
            if (isset($attributeGroupsList[1])) {
                $attr2Values = $attributeGroupsList[1]['values'];
                $attr2Name = $attributeGroupsList[1]['name'];

                // Use reference sheet for Attribute 2
                $refSheet2 = $spreadsheet->createSheet();
                $refSheet2->setTitle('Attribute2Values');

                foreach ($attr2Values as $index => $value) {
                    $refSheet2->setCellValue('A' . ($index + 1), $value);
                }

                $validation = $sheet->getCell('AA2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
                    ->setAllowBlank(false)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                    ->setErrorTitle('Invalid ' . $attr2Name)->setError('Select a valid ' . $attr2Name)
                    ->setPromptTitle($attr2Name . ' (Attribute 2)')
                    ->setPrompt('Select ' . $attr2Name . ' value')
                    ->setFormula1('=Attribute2Values!$A$1:$A$' . count($attr2Values));

                for ($row = 2; $row <= 1000; $row++) {
                    $sheet->getCell('AA' . $row)->setDataValidation(clone $validation);
                }
            }
        }

        // Active status dropdown (Column AI)
        $validation = $sheet->getCell('AI2')->getDataValidation();
        $validation->setType(DataValidation::TYPE_LIST)->setErrorStyle(DataValidation::STYLE_INFORMATION)
            ->setAllowBlank(true)->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
            ->setErrorTitle('Invalid Status')->setPromptTitle('Active Status')
            ->setFormula1('"0,1"');

        for ($row = 2; $row <= 1000; $row++) {
            $sheet->getCell('AI' . $row)->setDataValidation(clone $validation);
        }
    }

    /**
     * Add sample data - 1 Product with 3 Variants
     */
    private function addSampleData($sheet, $categories, $brands, $brandModels, $productConditions, $productSuppliers, $productManufacturers, $productOrigins)
    {
        // Get sample data
        $parentCat = $categories->where('parent_id', 0)->first();
        $subCat = $categories->where('parent_id', '!=', 0)->first();
        $brand = $brands->first();
        $brandModel = $brandModels->first();
        $condition = $productConditions->first();
        $supplier = $productSuppliers->first();
        $manufacturer = $productManufacturers->first();
        $origin = $productOrigins->first();

        // Get first 2 attributes
        $attributesData = DB::table('product_attribute')
            ->join('product_attribute_values', 'product_attribute_values.attribute_id', '=', 'product_attribute.attribute_id')
            ->where([
                'product_attribute.attribute_status' => 1,
                'product_attribute.is_deleted' => 0,
                'product_attribute_values.is_deleted' => 0
            ])
            ->select(
                'product_attribute.attribute_id',
                'product_attribute.attribute_name',
                'product_attribute_values.attribute_values_id',
                'product_attribute_values.attribute_values as attribute_value'
            )
            ->orderBy('product_attribute.attribute_id')
            ->orderBy('product_attribute_values.attribute_values_id')
            ->limit(10)
            ->get();

        // Group by attribute
        $attributes = [];
        foreach ($attributesData as $attr) {
            if (!isset($attributes[$attr->attribute_id])) {
                $attributes[$attr->attribute_id] = [
                    'id' => $attr->attribute_id,
                    'name' => $attr->attribute_name,
                    'values' => []
                ];
            }
            $attributes[$attr->attribute_id]['values'][] = [
                'id' => $attr->attribute_values_id,
                'value' => $attr->attribute_value
            ];
        }

        $attributesList = array_values($attributes);
        $attr1 = $attributesList[0] ?? ['id' => '1', 'name' => 'Color', 'values' => [['id' => '1', 'value' => 'Red'], ['id' => '2', 'value' => 'Blue']]];
        $attr2 = $attributesList[1] ?? ['id' => '2', 'name' => 'Size', 'values' => [['id' => '5', 'value' => 'Small'], ['id' => '6', 'value' => 'Medium']]];

        // Sample rows: Only 1 Row with sample data
        // Helper function to format name with Arabic
        $formatName = function($item, $arabicField = 'name_ar') {
            if (!$item) return '';
            $displayName = $item->name;
            $arabicName = $item->$arabicField ?? null;
            if (!empty($arabicName)) {
                $displayName .= ' (' . $arabicName . ')';
            }
            return $item->id . ' - ' . $displayName;
        };

        $sampleRows = [
            // Row 2 - Sample Product (with multiple brands: Brand 2 & Brand 4)
            // Brand 2 has Models: 5, 6 | Brand 4 has Models: 2, 3
            2 => [
                'A' => 'Professional Battery Set',
                'B' => 'مجموعة بطاريات احترافية',
                'C' => $parentCat ? $formatName($parentCat) : '1 - Auto Parts',
                'D' => $subCat ? $formatName($subCat) : '2 - Brakes',
                'E' => '',
                'F' => $brand ? $formatName($brand) : '2 - Brand2',
                'G' => '2,4',
                'H' => $brandModel ? $formatName($brandModel) : '5 - Model5',
                'I' => '5,6,2,3',
                'J' => '4 - Option4',
                'K' => '[{"option_id":4,"model_id":5,"brand_id":2,"start_year":2020,"end_year":2025,"years":[2020,2021,2022,2023,2024,2025]},{"option_id":3,"model_id":6,"brand_id":2,"start_year":2020,"end_year":2025,"years":[2020,2021,2022,2023,2024,2025]},{"option_id":2,"model_id":2,"brand_id":4,"start_year":2020,"end_year":2025,"years":[2020,2021,2022,2023,2024,2025]},{"option_id":8,"model_id":3,"brand_id":4,"start_year":2020,"end_year":2025,"years":[2020,2021,2022,2023,2024,2025]}]',
                'L' => 'BAT-SET-001',
                'M' => $condition ? $formatName($condition, 'name_arabic') : '1 - New',
                'N' => $supplier ? $formatName($supplier, 'name_ar') : '',
                'O' => $manufacturer ? $formatName($manufacturer, 'name_ar') : '',
                'P' => $origin ? $formatName($origin, 'name_arabic') : '',
                'Q' => '2.5',
                'R' => '25',
                'S' => '15',
                'T' => '5',
                'U' => 'High quality professional battery set for reliable power.',
                'V' => 'مجموعة بطاريات احترافية عالية الجودة للطاقة الموثوقة',
                'W' => '30 day return policy. Unused items only.',
                'X' => 'سياسة إرجاع لمدة 30 يومًا. العناصر غير المستخدمة فقط',
                'Y' => 'https://www.youtube.com/watch?v=example123',
                'Z' => $attr1['values'][0]['id'] . ' - ' . $attr1['values'][0]['value'],
                'AA' => $attr2['values'][0]['id'] . ' - ' . $attr2['values'][0]['value'],
                'AB' => '149.99',
                'AC' => '129.99',
                'AD' => '50',
                'AE' => '{"Material":"Lithium","Warranty":"3 Years"}',
                'AF' => '{"المادة":"ليثيوم","الضمان":"3 سنوات"}',
                'AG' => 'battery,automotive,power,car accessories',
                'AH' => 'بطارية,سيارات,طاقة,إكسسوارات السيارات',
                'AI' => '1',
                'AJ' => 'test1.png',
                'AK' => 'test2.png,test3.png,test4.png',
                'AL' => '199.99',
                'AM' => '149.99',
                'AN' => '100'
            ],
            // Row 3 - Variant 2 (Red, Medium)
            3 => [
                'A' => 'Professional Battery Set',
                'B' => 'مجموعة بطاريات احترافية',
                'C' => $parentCat ? $formatName($parentCat) : '1 - Auto Parts',
                'D' => $subCat ? $formatName($subCat) : '2 - Brakes',
                'E' => '',
                'F' => $brand ? $formatName($brand) : '2 - Brand2',
                'G' => '2,4',
                'H' => $brandModel ? $formatName($brandModel) : '1 - Camry',
                'I' => '',
                'J' => '',
                'K' => '',
                'L' => 'BAT-SET-001',
                'M' => $condition ? $formatName($condition, 'name_arabic') : '1 - New',
                'N' => $supplier ? $formatName($supplier, 'name_ar') : '',
                'O' => $manufacturer ? $formatName($manufacturer, 'name_ar') : '',
                'P' => $origin ? $formatName($origin, 'name_arabic') : '',
                'Q' => '2.5',
                'R' => '25',
                'S' => '15',
                'T' => '5',
                'U' => 'High quality professional battery set for reliable power.',
                'V' => 'مجموعة بطاريات احترافية عالية الجودة للطاقة الموثوقة',
                'W' => '30 day return policy. Unused items only.',
                'X' => 'سياسة إرجاع لمدة 30 يومًا. العناصر غير المستخدمة فقط',
                'Y' => '',
                'Z' => $attr1['values'][0]['id'] . ' - ' . $attr1['values'][0]['value'],
                'AA' => (isset($attr2['values'][1]) ? $attr2['values'][1]['id'] : '6') . ' - ' . (isset($attr2['values'][1]) ? $attr2['values'][1]['value'] : 'Medium'),
                'AB' => '159.99',
                'AC' => '139.99',
                'AD' => '30',
                'AE' => '',
                'AF' => '',
                'AG' => '',
                'AH' => '',
                'AI' => '',
                'AJ' => '',
                'AK' => '',
                'AL' => '',
                'AM' => ''
            ],
            // Row 4 - Variant 3 (Blue, Small)
            4 => [
                'A' => 'Professional Battery Set',
                'B' => 'مجموعة بطاريات احترافية',
                'C' => $parentCat ? $formatName($parentCat) : '1 - Auto Parts',
                'D' => $subCat ? $formatName($subCat) : '2 - Brakes',
                'E' => '',
                'F' => $brand ? $formatName($brand) : '2 - Brand2',
                'G' => '2,4',
                'H' => $brandModel ? $formatName($brandModel) : '1 - Camry',
                'I' => '',
                'J' => '',
                'K' => '',
                'L' => 'BAT-SET-001',
                'M' => $condition ? $formatName($condition, 'name_arabic') : '1 - New',
                'N' => $supplier ? $formatName($supplier, 'name_ar') : '',
                'O' => $manufacturer ? $formatName($manufacturer, 'name_ar') : '',
                'P' => $origin ? $formatName($origin, 'name_arabic') : '',
                'Q' => '2.5',
                'R' => '25',
                'S' => '15',
                'T' => '5',
                'U' => 'High quality professional battery set for reliable power.',
                'V' => 'مجموعة بطاريات احترافية عالية الجودة للطاقة الموثوقة',
                'W' => '30 day return policy. Unused items only.',
                'X' => 'سياسة إرجاع لمدة 30 يومًا. العناصر غير المستخدمة فقط',
                'Y' => '',
                'Z' => (isset($attr1['values'][1]) ? $attr1['values'][1]['id'] : '2') . ' - ' . (isset($attr1['values'][1]) ? $attr1['values'][1]['value'] : 'Blue'),
                'AA' => $attr2['values'][0]['id'] . ' - ' . $attr2['values'][0]['value'],
                'AB' => '149.99',
                'AC' => '129.99',
                'AD' => '25',
                'AE' => '',
                'AF' => '',
                'AG' => '',
                'AH' => '',
                'AI' => '',
                'AJ' => '',
                'AK' => '',
                'AL' => '',
                'AM' => ''
            ]
        ];

        // Write sample data
        foreach ($sampleRows as $rowNum => $rowData) {
            foreach ($rowData as $col => $value) {
                $sheet->setCellValue($col . $rowNum, $value);
            }
        }
    }



    /**
     * Build category hierarchyad
     */
    private function buildCategoryHierarchy($categories)
    {
        $hierarchy = [];
        $categoriesById = $categories->keyBy('id');

        foreach ($categories as $category) {
            if ($category->parent_id == 0) {
                $hierarchy[$category->id] = [
                    'id' => $category->id,
                    'name' => $category->name,
                    'children' => []
                ];
            }
        }

        foreach ($categories as $category) {
            if ($category->parent_id > 0 && isset($hierarchy[$category->parent_id])) {
                $hierarchy[$category->parent_id]['children'][] = [
                    'id' => $category->id,
                    'name' => $category->name,
                    'parent_name' => $categoriesById[$category->parent_id]->name ?? ''
                ];
            }
        }

        return $hierarchy;
    }
}
