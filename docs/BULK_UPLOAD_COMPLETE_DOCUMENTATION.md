# Complete Bulk Upload Documentation

## Table of Contents
1. [Overview](#overview)
2. [System Architecture](#system-architecture)
3. [File Structure](#file-structure)
4. [Upload Flow](#upload-flow)
5. [Product Types](#product-types)
6. [CSV Format Specifications](#csv-format-specifications)
7. [Processing Logic](#processing-logic)
8. [Database Operations](#database-operations)
9. [Error Handling](#error-handling)
10. [API Endpoints](#api-endpoints)
11. [Troubleshooting](#troubleshooting)

## Overview

The bulk upload system allows administrators to import multiple products via CSV/Excel files. It supports both simple products and variant products with automatic detection based on product name repetition.

### Key Features
- **Automatic Product Type Detection**: Simple vs Variant products
- **Excel/CSV Support**: .xlsx, .xls, .csv formats
- **Template Generation**: Dynamic templates with current data
- **Progress Tracking**: Real-time upload progress
- **Error Reporting**: Detailed validation and processing errors
- **Transaction Safety**: Database rollback on failures
- **Logging**: Comprehensive debug logging

## System Architecture

```
┌─────────────────┐    ┌──────────────────┐    ┌─────────────────┐
│   Frontend UI   │    │   Controller     │    │   Database      │
│                 │    │                  │    │                 │
│ - Upload Form   │───▶│ - File Validation│───▶│ - product       │
│ - Progress Bar  │    │ - Data Processing│    │ - product_      │
│ - Templates     │    │ - Error Handling │    │   categories    │
│ - Error Display │◀───│ - Response       │    │ - product_      │
└─────────────────┘    └──────────────────┘    │   details       │
                                                │ - product_      │
                                                │   selected_     │
                                                │   attribute_    │
                                                │   list          │
                                                │ - product_      │
                                                │   variations    │
                                                └─────────────────┘
```

## File Structure

### Controller
- **Location**: `app/Http/Controllers/admin/ProductBulkUploadController.php`
- **Purpose**: Main controller handling all bulk upload operations

### Routes
- **Location**: `routes/web.php` (Lines 395-400)
- **Endpoints**:
  ```php
  Route::get("products/bulk-upload", "ProductBulkUploadController@index")
  Route::get("products/bulk-upload/template", "ProductBulkUploadController@downloadTemplate")
  Route::get("products/bulk-upload/template-variant", "ProductBulkUploadController@downloadVariantTemplate")
  Route::post("products/bulk-upload/upload", "ProductBulkUploadController@upload")
  Route::get("products/bulk-upload/progress", "ProductBulkUploadController@getProgress")
  Route::post("products/bulk-upload/debug", "ProductBulkUploadController@debugFile")
  ```

### Views
- **Location**: `resources/views/admin/product/bulk_upload.blade.php`
- **Features**: Upload interface, progress tracking, error display

### Models Used
- `ProductModel` - Main product operations
- `ProductAttribute` - Variant attribute management
- `ProductDetail` - Product details
- `Categories` - Product categories
- `Brands` - Product brands

## Upload Flow

### 1. File Upload Process
```
User Uploads File
       ↓
File Validation (Format, Size)
       ↓
File Reading (Excel/CSV Parser)
       ↓
Header Validation
       ↓
Product Type Detection
       ↓
┌─────────────────┬─────────────────┐
│ Simple Products │ Variant Products│
├─────────────────┼─────────────────┤
│ Process Each    │ Group by Name   │
│ Row Separately  │ Process Groups  │
└─────────────────┴─────────────────┘
       ↓
Database Operations
       ↓
Success/Error Response
```

### 2. Product Type Detection
```php
// In detectVariantProducts() method
foreach ($rows as $row) {
    $productName = trim($row[$headerMap['product_name*'] ?? $headerMap['product_name'] ?? 0] ?? '');
    $productNames[] = $productName;
}

$nameCounts = array_count_values($productNames);
// If any name appears > 1 time = Variant Products
return max($nameCounts) > 1;
```

## Product Types

### Simple Products
- **Characteristics**: One row per product
- **Processing**: Individual row processing
- **Database**: Single record in `product` + related tables

### Variant Products
- **Characteristics**: Multiple rows with same `product_name`
- **Processing**: Grouped processing by product name
- **Database**: One `product` record + multiple `product_selected_attribute_list` records

## CSV Format Specifications

### Simple Product Template
```csv
product_name,category_names,brand_name,product_desc_full,regular_price,sale_price,stock_quantity,product_code,weight,length,width,height,shipment_and_policies,extra_info_title,extra_info,specifications,product_details,active,new_arrival,bar_code
```

### Variant Product Template
```csv
product_name*,category_ids*,brand_id,product_desc_full,product_full_descr,variant_name,attribute_ids*,attribute_values*,regular_price*,sale_price*,stock_quantity*,product_code,weight,length,width,height,shipment_and_policies,extra_info_title,extra_info,specifications,product_details,active,new_arrival,bar_code
```

### Field Specifications

#### Required Fields (marked with *)
- `product_name*` - Product name (groups variants)
- `category_ids*` - Comma-separated category IDs (e.g., "3,5,12")
- `attribute_ids*` - Comma-separated attribute IDs for variants (e.g., "2,1")
- `attribute_values*` - Comma-separated attribute value IDs (e.g., "2,1")
- `regular_price*` - Numeric price
- `sale_price*` - Numeric price (must be ≤ regular_price)
- `stock_quantity*` - Integer quantity

#### Special Formats
- **Specifications**: `"Key1:Value1|Key2:Value2"` format
- **Product Details**: `"Detail1:Info1|Detail2:Info2"` format
- **Category IDs**: `"3,5,12"` - Comma-separated integers
- **Attribute IDs**: `"2,1"` - Must match attribute_values count
- **Attribute Values**: `"2,1"` - Must exist in database

### Example Variant Product CSV
```csv
product_name*,category_ids*,brand_id,variant_name,attribute_ids*,attribute_values*,regular_price*,sale_price*,stock_quantity*,specifications,product_details
"Premium Brake Pad Set",3,1,"Front Brake Pads","2,1","2,1",45.99,39.99,50,"Material:Ceramic|Type:Front","Brand:Premium|Application:Front"
"Premium Brake Pad Set",3,1,"Rear Brake Pads","2,1","3,1",39.99,34.99,45,"Material:Ceramic|Type:Rear","Brand:Premium|Application:Rear"
```

## Processing Logic

### Simple Product Processing
```php
// In processSingleProducts() method
foreach ($rows as $index => $row) {
    // 1. Map row data to associative array
    // 2. Validate required fields
    // 3. Process categories and brands
    // 4. Parse specifications and product details
    // 5. Create product with all related data
}
```

### Variant Product Processing
```php
// In processVariantProducts() method

// 1. Group rows by product_name
$productGroups = [];
foreach ($rows as $index => $row) {
    $productName = trim($row[$headerMap['product_name*']]);
    $productGroups[$productName][] = ['row' => $row, 'index' => $index];
}

// 2. Process each product group
foreach ($productGroups as $productName => $variants) {
    // 2a. Validate all variants in group
    foreach ($variants as $variantData) {
        $validationResult = $this->validateVariantRow($productData, $rowNumber);
    }

    // 2b. If all valid, create variant product
    if (all_valid) {
        $this->createVariantProduct($productName, $variantResults, $productIdentityId);
    }
}
```

### Variant Product Creation
```php
// In createVariantProduct() method

DB::beginTransaction();

// 1. Create main product record
$productId = DB::table('product')->insertGetId($productInsert);

// 2. Insert product categories
foreach ($categories as $categoryId) {
    DB::table('product_category')->insert([...]);
}

// 3. Create each variant
foreach ($variantResults as $variantResult) {
    // 3a. Create variant in product_selected_attribute_list
    $productAttribute = ProductAttribute::create($variantInsert);
    $variantId = $productAttribute->product_attribute_id;

    // 3b. Link attributes in product_variations
    for ($i = 0; $i < count($attributeIds); $i++) {
        DB::table('product_variations')->insert([
            'product_id' => $productId,
            'product_attribute_id' => $variantId,
            'attribute_id' => $attributeIds[$i],
            'attribute_values_id' => $attributeValues[$i]
        ]);
    }
}

// 4. Insert specifications
foreach ($specifications as $spec) {
    DB::table('product_specifications')->insert([...]);
}

// 5. Insert product details
foreach ($productDetailArray as $detail) {
    ProductDetail::create([
        'product_id' => $productId,
        'name' => $detail['name']
    ]);
}

DB::commit();
```

## Database Operations

### Tables Involved

#### product
- Main product information
- `product_type`: 1 = Simple, 2 = Variant
- `default_attribute_id`: Points to default variant

#### product_category
- Links products to categories
- Many-to-many relationship

#### product_selected_attribute_list (Variants)
- Stores variant-specific data (price, stock, images)
- Each variant = one record
- Primary key: `product_attribute_id`

#### product_variations
- Links variants to attribute values
- Maps: product_id → product_attribute_id → attribute_id → attribute_values_id

#### product_details
- Stores additional product details
- Simple key-value storage

#### product_specifications
- Stores product specifications
- Key-value pairs with titles and descriptions

### Database Schema Flow for Variants
```sql
-- 1. Main Product
INSERT INTO product (product_name, product_type, ...) VALUES ('Brake Pad Set', 2, ...);
-- Returns product_id = 100

-- 2. Categories
INSERT INTO product_category (product_id, category_id) VALUES (100, 3);

-- 3. Variant 1 (Red/Small)
INSERT INTO product_selected_attribute_list (product_id, regular_price, sale_price, ...)
VALUES (100, 45.99, 39.99, ...);
-- Returns product_attribute_id = 500

-- 4. Link Variant 1 to Attributes
INSERT INTO product_variations (product_id, product_attribute_id, attribute_id, attribute_values_id)
VALUES (100, 500, 2, 2),  -- Color: Red
       (100, 500, 1, 1);  -- Size: Small

-- 5. Variant 2 (Red/Medium)
INSERT INTO product_selected_attribute_list (product_id, regular_price, sale_price, ...)
VALUES (100, 39.99, 34.99, ...);
-- Returns product_attribute_id = 501

-- 6. Link Variant 2 to Attributes
INSERT INTO product_variations (product_id, product_attribute_id, attribute_id, attribute_values_id)
VALUES (100, 501, 2, 3),  -- Color: Red
       (100, 501, 1, 1);  -- Size: Medium

-- 7. Product Details
INSERT INTO product_details (product_id, name) VALUES
(100, 'Brand: Premium'),
(100, 'Application: Front Axle');

-- 8. Specifications
INSERT INTO product_specifications (product_id, spec_title, spec_descp) VALUES
(100, 'Material', 'Ceramic'),
(100, 'Type', 'Front Axle');
```

## Error Handling

### Validation Levels

#### 1. File Level Validation
```php
// File format validation
$allowedMimeTypes = [
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
    'application/vnd.ms-excel', // .xls
    'text/csv', // .csv
    'application/csv'
];

// File size validation (max 10MB)
if ($request->file('bulk_file')->getSize() > 10485760) {
    return response()->json(['status' => 0, 'message' => 'File too large']);
}
```

#### 2. Data Level Validation
```php
// Required field validation
$missingFields = [];
if (empty($productData['product_name*'])) $missingFields[] = 'product_name';
if (empty($productData['category_ids*'])) $missingFields[] = 'category_ids';
if (!is_numeric($productData['regular_price*'])) $missingFields[] = 'regular_price';
if (!is_numeric($productData['sale_price*'])) $missingFields[] = 'sale_price';

// Business logic validation
if ($productData['sale_price'] > $productData['regular_price']) {
    return ['valid' => false, 'error' => 'Sale price cannot be greater than regular price'];
}
```

#### 3. Database Level Validation
```php
// Category validation
$categoryIds = $this->processCategoryIds($productData['category_ids']);
if (empty($categoryIds)) {
    return ['valid' => false, 'error' => 'Invalid category IDs'];
}

// Attribute validation (for variants)
$validAttributes = DB::table('product_attribute')
    ->whereIn('attribute_id', $attributeIds)
    ->where('attribute_status', 1)
    ->pluck('attribute_id')->toArray();
```

### Error Response Format
```json
{
    "status": 0,
    "message": "Bulk upload completed. 5 products imported successfully, 2 failed.",
    "errors": [
        "Row 3: Missing required field: regular_price",
        "Row 7: Sale price cannot be greater than regular price",
        "Product 'Brake Pad Set': Invalid attribute combination"
    ]
}
```

## API Endpoints

### 1. GET /admin/products/bulk-upload
**Purpose**: Display bulk upload page
**Response**: HTML view with upload form

### 2. GET /admin/products/bulk-upload/template
**Purpose**: Download simple product template
**Response**: Excel file with proper headers and data validation

### 3. GET /admin/products/bulk-upload/template-variant
**Purpose**: Download variant product template
**Response**: Excel file with variant-specific headers and examples

### 4. POST /admin/products/bulk-upload/upload
**Purpose**: Process uploaded file
**Parameters**:
- `bulk_file`: File (required)
- `_token`: CSRF token

**Response**:
```json
{
    "status": 1,
    "message": "Bulk upload completed. 10 products imported successfully, 0 failed.",
    "errors": []
}
```

### 5. GET /admin/products/bulk-upload/progress
**Purpose**: Get upload progress (AJAX)
**Parameters**: `session_id`
**Response**:
```json
{
    "status": "processing",
    "processed": 50,
    "total": 100,
    "current_item": "Processing Product ABC..."
}
```

### 6. POST /admin/products/bulk-upload/debug
**Purpose**: Debug uploaded file structure
**Response**: File analysis and structure information

## Troubleshooting

### Common Issues

#### 1. Product Details Not Saving
**Problem**: Product details appear empty after upload
**Solution**: Check CSV format - use `"Key:Value|Key:Value"` format
**Fixed in**: Lines 905-950 of ProductBulkUploadController.php

#### 2. Variant Attributes Not Linking
**Problem**: Variants created but attributes not linked properly
**Cause**: Mismatch between attribute_ids and attribute_values arrays
**Solution**: Ensure both arrays have same count and valid IDs

#### 3. Category Validation Failures
**Problem**: "Invalid category IDs" error
**Cause**: Non-existent category IDs in CSV
**Solution**: Use category IDs from database, not names

#### 4. Memory Limit Exceeded
**Problem**: Large files cause memory errors
**Solution**: Process in chunks, increase PHP memory_limit

#### 5. Transaction Rollbacks
**Problem**: Products partially created then rolled back
**Cause**: Database constraint violations
**Solution**: Check logs for specific SQL errors

### Debug Logging
```php
// Enable comprehensive logging
Log::info("Processing variant product group {$productIdentityId}: {$productName}");
Log::info("Product details parsing:", [
    'raw_input' => $firstVariant['product_details'],
    'parsed_data' => $productDetailsData
]);
Log::error("Error creating variant product: " . $e->getMessage());
```

### Performance Optimization
- **Batch Processing**: Process products in groups of 100
- **Memory Management**: Use generators for large files
- **Database Optimization**: Use bulk inserts where possible
- **Caching**: Cache category and brand lookups

### Testing Checklist
- [ ] Simple product upload
- [ ] Variant product upload
- [ ] Mixed file handling
- [ ] Error handling
- [ ] Memory limits
- [ ] Large file processing
- [ ] Invalid data handling
- [ ] Database rollbacks

## File Size Limits
- **Maximum File Size**: 10MB
- **Maximum Products**: 1000 per upload
- **Memory Limit**: 512MB recommended
- **Execution Time**: 10 minutes maximum

## Security Considerations
- **File Type Validation**: Only Excel/CSV allowed
- **CSRF Protection**: All POST requests protected
- **Permission Checks**: `products_add` permission required
- **Input Sanitization**: All data trimmed and validated
- **SQL Injection Prevention**: Using Eloquent ORM and prepared statements

This documentation covers the complete bulk upload system functionality, architecture, and troubleshooting guidelines.