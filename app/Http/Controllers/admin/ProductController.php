<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductModel;
use App\Models\Categories;
use App\Models\VendorModel;
use App\Models\Stores;
use App\CustomRequestModel;
use App\Models\ProductMasterModel;
use App\RequestModel;
use App\Models\ProductDocsModel;
use App\Models\Brands;
use Validator;
use DB;
use App\Models\ProductAttribute;
use App\Models\Common;
use App\Traits\StoreImageTrait;
use App\Models\ModaSubCategories;
use App\Models\ModaMainCategories;
use App\Models\FeaturedProducts;
use App\Models\FeaturedProductsImg;
use App\Models\ActivityType;
use App\Models\AccountType;
use App\Models\Cuisine;
use App\Models\ProductCuisines;
use App\Models\Productfeatures;
use App\Models\ProductDetail;
use App\Models\Productfeature;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    use StoreImageTrait;
    const PRODUCT_TYPE_SIMPLE = 1;
    const PRODUCT_TYPE_VARIABLE = 2;
    const ATTRIBUTE_COL_START = 26;
     public function index()
    {
        if(!GetUserPermissions('products_view')){
             return redirect()->to('admin/dashboard');
         }
        $page_heading = "Products";

        $is_food  = '';
        $p_name  = 'Product';
        $page_heading  = 'Products';
        if(auth()->user()->activity_id == '5'){
            $p_name  = 'Dish';
            $page_heading  = 'Dishes';
            $is_food  = '1';
        }
        $adminuser_id = auth()->user()->id;
        if ($adminuser_id == 1) {
            $filter = ['product.deleted'=>0];
        }else{
            $filter = ['product.deleted'=>0, 'users.id' => auth()->user()->id];
        }

       // $filter = ['product.deleted'=>0, 'users.id' => auth()->user()->id];
        $params = [];
        $category_ids = [];
        $sr_key=$_GET['search_key'] ?? '';
        $sr_key = str_replace("'","",$sr_key);
        $params['search_key'] = $sr_key;
        $from = isset($_GET['from']) ? $_GET['from'] : '';
        $to = isset($_GET['to']) ? $_GET['to'] : '';
        $vendor = isset($_GET['vendor']) ? $_GET['vendor'] : '';
        $params['from'] = $from;
        $params['to'] = $to;
        if($vendor){
        $filter['product.product_vender_id'] = $vendor ;
        }
        $category = isset($_GET['category']) ? $_GET['category'] : '';
        $params['category'] = $category;
        if($category){
            $category_ids[0] = $category;
        }

        $search_key = $params['search_key'];

        $sortby = "product.id";
        $sort_order = "desc";
        if(isset($_GET['sort_type']) && $_GET['sort_type'] !="") {
            if($_GET['sort_type'] ==1) {
                $sortby = "product.product_name";
                $sort_order = "asc";
            } else if($_GET['sort_type'] ==2) {
                $sortby = "product.product_name";
                $sort_order = "desc";
            } else if($_GET['sort_type'] ==3) {
                $sortby = "product.id";
                $sort_order = "asc";
            } else if($_GET['sort_type'] ==4) {
                $sortby = "product.id";
                $sort_order = "desc";
            } else if($_GET['sort_type'] ==5) {
                $sortby = "product.updated_at";
                $sort_order = "asc";
            } else if($_GET['sort_type'] ==6) {
                $sortby = "product.updated_at";
                $sort_order = "desc";
            }
        }
        $list = ProductModel::get_products_list($filter, $params,$sortby,$sort_order)->paginate(10);
        

        // $parent_categories_list = $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0])->get()->toArray();
        // $parent_categories_list = Categories::where(['deleted'=>0,'active'=>1])->where('parent_id','!=',0)->get()->toArray();

        $parent_categories_list = $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0]);;
        $parent_categories_list =  $parent_categories =  $parent_categories_list->get()->toArray();



        // Build category list with Arabic names in parentheses
        $category_list = [];
        foreach ($parent_categories as $cat) {
            $displayName = $cat['name'];
            if (!empty($cat['name_ar'])) {
                $displayName .= ' (' . $cat['name_ar'] . ')';
            }
            $category_list[$cat['id']] = $displayName;
        }
        asort($category_list);
        
        $sellers = VendorModel::leftJoin('stores', 'stores.vendor_id', '=', 'users.id')->where(['users.role'=>'3','users.verified'=>'1','users.deleted'=>'0','users.deleted'=>'0'])->select('users.*', 'stores.store_name as store_name')->get();
        $sub_categories = [];
        foreach ($parent_categories_list as $row) {
            $sub_categories[$row['parent_id']][$row['id']] = $row['name'];
        }
        $sub_category_list = $sub_categories;
       

        return view("admin.product.list", compact("page_heading","sellers", "list","search_key",'category_list','sub_category_list','from','to','category_ids','category','p_name','is_food'));

    }
  
    public function delete_product($id = '')
    {
        $check = Common::check_already('order_products',['product_id'=>$id,'product_type'=>'1']);
        $status = 0;
        // if($check != 1)
        // {
            ProductModel::where('id', $id)->update(['deleted' => 1]);
            $status = "1";
            $message = "Product removed successfully";
        // }
        // else
        // {
        //     $message = "Unable to delete child details exist";
        // }
        
        echo json_encode(['status' => $status, 'message' => $message]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id = "")
    { 
        //dd('smeel');
        $page_heading = "Create Product";
        $food = get_food_activity();

        $p_name = 'Product';
        $is_food = '';
        if($food && request()->activity_id && strtolower($food->name) == 'food'){
            $page_heading = "Create Dish";
            $p_name = 'Dish';
            $is_food = '1';
        }

        $brand   = Brands::where(['deleted' => 0, 'active' => 1])->get();
     
        $product_master = ProductMasterModel::where(['deleted'=>0,'active'=>1])->get();
        //
       
        $mode         = "Create";
        $category_ids = [];
        $parent_category_id = '';
        $subcategory_id = '';
        $child_category_id = '';
        $brands = []; // Array of selected brand IDs
        $brand_model_id = '';
        $brand_model_ids = [];
        $model_option_id = '';
        $model_option_ids = [];
        $action = "add";
        $active       = '1';
        $specs        = [];
        $items        = [];
        $items        = [];
        $name         = '';
        $product_name_ar = '';
        $master_product = '';
        $seller_user_id  = isset($_GET['vendor']) ? $_GET['vendor'] : '';
        $selected_activity_id = '';
        if($seller_user_id){
            $vendor = VendorModel::where(['role'=>'3','verified'=>'1','deleted'=>'0','deleted'=>'0'])->where('id',$seller_user_id);
            $vendor = $vendor->first();
            if($vendor){
                $selected_activity_id = $vendor->activity_id;
                $brand   = Brands::where(['deleted' => 0, 'active' => 1])->get();
            }

        }
        $store_id               = '';
        $description  = '';
        $image_path   = '';
        $docs=[];
        $sku = "";
        $meta_title = "";
        $meta_keyword = "";
        $meta_description = "";
        $product_type = 2; // Always use variant mode
        $attributes = ProductModel::getProductAttributes();
        $attribute_list = [];
        foreach ($attributes as $row) {
            if ( !isset($attribute_list[$row->attribute_id]['name']) ) {
                $attribute_list[$row->attribute_id]['name'] = $row->attribute_name;
            }
            $attribute_list[$row->attribute_id]['values'][] = [$row->attribute_values_id, $row->attribute_values];
        }
        $regular_price = '';
        $pr_code = '';
        $sale_price = '';
        $readonly =  FALSE;
        $stock_quantity = '';
        $input_index = 1;
        $product_desc = "";
        $t_variant_allow_backorder  = "";
        $taxable  = "";
        $default_category_id = "";
        $default_attribute_id = "";
        $size_chart = "";
        $shipment_and_policies="";
        $prod_features=[];
        $product_details = [];
        $prod_features_ids=[];
        $product_weight = "";
        $product_length = "";
        $product_width = "";
        $product_height = "";
        $product_measurement_id = "";
        $product_part_number = "";
        $minimum_order_quantity = 1;
        $is_wholesale = 0;
        $wholesale_quantity = "";
        $wholesale_discount_percentage = "";
        $product_current_price = "";
        $product_discounted_price = "";
        $product_stock_quantity = "";
        $product_tags = "";
        $product_tags_arabic = "";

        $sellers = VendorModel::leftJoin('stores', 'stores.vendor_id', '=', 'users.id')->where(['users.role'=>'3','users.verified'=>'1','users.deleted'=>'0','users.deleted'=>'0'])->select('users.*', 'stores.store_name as store_name')->get();
        
        $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0]);

        if(request()->activity_id){
            $parent_categories->where('activity_id',request()->activity_id);
        }else if($selected_activity_id){
            $parent_categories->where('activity_id',$selected_activity_id);
        }else{
            $parent_categories->whereIn('activity_id',[7,3]);
        }
        $parent_categories_list =  $parent_categories = $parent_categories->get()->toArray();


        $parent_categories_list = Categories::where(['deleted'=>0,'active'=>1])->where('parent_id','!=',0);
        if(request()->activity_id){
            $parent_categories_list->where('activity_id',request()->activity_id);
        }else if($selected_activity_id){
            $parent_categories_list->where('activity_id',$selected_activity_id);
        }
        $parent_categories_list = $parent_categories_list->get()->toArray();

        // Build category list with Arabic names in parentheses
        $category_list = [];
        foreach ($parent_categories as $cat) {
            $displayName = $cat['name'];
            if (!empty($cat['name_ar'])) {
                $displayName .= ' (' . $cat['name_ar'] . ')';
            }
            $category_list[$cat['id']] = $displayName;
        }
        asort($category_list);

        $sub_categories = [];
        foreach ($parent_categories_list as $row) {
            $sub_categories[$row['parent_id']][$row['id']] = $row['name'];
        }
        $sub_category_list = $sub_categories;
        $combinations = [];
        $variantAttributeMaps = []; // Map of attribute_id => value_id for each variant
        $selected_attributes = [];
        $product_variations = [];
        $attribute_value_ids = [];
        $attribute_values = [];
        $stores           = [];
        $product          = [];
        $product_desc_full = "";
        $product_desc_full_arabic = "";
        $bar_code = "";
        $product_code = "";
        $activity_id = $selected_activity_id ? $selected_activity_id : '';
        $activity_types = ActivityType::select('id','name as activity_name')->where(['deleted' => 0, 'account_id' => AccountType::COMMERCIAL_CENTER])->get();
        $Cuisines = Cuisine::where(['deleted' => '0','status' => '1'])->orderBy('sort_order', 'asc')->get();
        $Cuisines_ids = [];
        
        $moda_sub_categories = []; 
        $moda_sub_categories = []; 
        if($id !="" && $id >0 ) {
            $product = ProductModel::getProductInfo($id); //print_r($product); die();

            $prod_features=Productfeatures::where('product_id',$id)->get();
            $product_details=ProductDetail::where('product_id',$id)->get();
            
            $prod_features_ids=Productfeatures::where('product_id',$id)->pluck('product_feature_id')->toArray();
            
            $action = "edit";
            if($product){
                $product = $product[0];
                $docs = ProductDocsModel::where('product_id',$id)->get()->toArray();
                $page_heading = "Edit Product";
                $mode         = "edit";
                if($is_food == '1'){
                    $page_heading = "Edit Dish";
                }
                $category_ids = [];
                $master_product = $product->master_product;
                // $readonly = ($product->product_status == 1 ) ? TRUE : FALSE;
                $activity_id = $product->activity_id;
                $product_type = $product->product_type;
                $sku = $product->product_unique_iden;
                $meta_title     = $product->meta_title;
                $meta_keyword   = $product->meta_keyword;
                $meta_description = $product->meta_description;
                $shipment_and_policies = $product->shipment_and_policies;
                $active       = $product->product_status;
                $name         = $product->product_name;
                $product_name_ar = $product->product_name_ar ?? '';
                $product_part_number = $product->product_part_number ?? '';
                $minimum_order_quantity = $product->minimum_order_quantity ?? 1;
                $is_wholesale = $product->is_wholesale ?? 0;
                $wholesale_quantity = $product->wholesale_quantity ?? '';
                $wholesale_discount_percentage = $product->wholesale_discount_percentage ?? '';
                $description  = $product->product_desc_full;
                $image_path          = "";
                $seller_user_id      = $product->product_vender_id;
                $store_id            = $product->store_id;
                $selected_attributes = [];
                $regular_price =$product->regular_price;
                $size_chart =$product->size_chart;
                $pr_code = $product->pr_code;;
                $t_variant_allow_backorder =$product->allow_back_order;
                $taxable =$product->taxable;
                $sale_price = $product->sale_price;
                $stock_quantity = $product->stock_quantity;
                $product_desc = $product->product_desc_short;
                $product_desc_full = $product->product_desc_full;
                $product_desc_full_arabic = $product->product_desc_full_arabic ?? '';
                $bar_code = $product->barcode;
                $product_code = $product->pr_code;
                $default_category_id = $product->default_category_id;
                $default_attribute_id = $product->default_attribute_id;

                // Decode product_brand_id (now stores array of brand IDs as JSON)
                $product_brand_id = $product->product_brand_id ?? '';
                $brands = [];
                if($product_brand_id) {
                    $decoded = json_decode($product_brand_id, true);
                    if(is_array($decoded)) {
                        $brands = $decoded;
                    } else {
                        // Old format: single ID - convert to array
                        $brands = [$product_brand_id];
                    }
                }

                // Decode brand_model_id (now stores array of model IDs as JSON)
                $brand_model_id = $product->brand_model_id ?? '';
                $brand_model_ids = [];
                if($brand_model_id) {
                    $decoded = json_decode($brand_model_id, true);
                    if(is_array($decoded)) {
                        $brand_model_ids = $decoded;
                        // For backward compatibility, set brand_model_id to first model
                        $brand_model_id = $decoded[0] ?? '';
                    } else {
                        // Old format: single ID
                        $brand_model_ids = [$brand_model_id];
                    }
                }

                // Decode model_option_id (stores options with years as JSON)
                $model_option_id = $product->model_option_id ?? '';
                $model_option_ids = [];
                if($model_option_id) {
                    $decoded = json_decode($model_option_id, true);
                    $model_option_ids = is_array($decoded) ? $decoded : [];
                }
                // Load dimension values
                $product_weight = $product->weight ?? '';
                $product_length = $product->length ?? '';
                $product_width = $product->width ?? '';
                $product_height = $product->height ?? '';
                $product_measurement_id = $product->product_measurement_id ?? '';
                $product_current_price = $product->product_current_price ?? '';
                $product_discounted_price = $product->product_discounted_price ?? '';
                $product_stock_quantity = $product->product_stock_quantity ?? '';
                $product_tags = $product->product_tags ?? '';
                $product_tags_arabic = $product->product_tags_arabic ?? '';
                $product_categories = ProductModel::get_product_categories($id);
                $category_ids       = array_column($product_categories,'category_id');

                // Get parent category, subcategory and child category for edit mode
                $parent_category_id = '';
                $subcategory_id = '';
                $child_category_id = '';

                if(!empty($category_ids)) {
                    // Build hierarchy for each category
                    $hierarchy_map = [];

                    foreach($category_ids as $cat_id) {
                        $cat = Categories::find($cat_id);
                        if($cat) {
                            $path = [];
                            $current = $cat;

                            // Build path from current to root
                            while($current) {
                                array_unshift($path, $current->id);
                                if($current->parent_id == 0) break;
                                $current = Categories::find($current->parent_id);
                            }

                            if(count($path) > count($hierarchy_map)) {
                                $hierarchy_map = $path;
                            }
                        }
                    }

                    // Assign based on hierarchy depth
                    if(isset($hierarchy_map[0])) {
                        $parent_category_id = $hierarchy_map[0]; // Root category
                    }
                    if(isset($hierarchy_map[1])) {
                        $subcategory_id = $hierarchy_map[1]; // Second level
                    }
                    if(isset($hierarchy_map[2])) {
                        $child_category_id = $hierarchy_map[2]; // Third level
                    }
                }

                $specs              = ProductModel::get_product_specs($id);
                $items              = ProductModel::get_product_items($id);
                $items              = ProductModel::get_product_items($id);
                $attribute_value_ids = [];  
                $product_variant_attributes = ProductModel::getProductVariationAttributes($id);
                $stores       = Stores::select('id','store_name')->where(['deleted' => 0,'active'=>1,'vendor_id'=>$seller_user_id])->get();

                $Cuisines = Cuisine::where(['deleted' => '0','status' => '1'])->orderBy('sort_order', 'asc')->get();
                $Cuisines_ids = ProductCuisines::where('product_id',$id)->pluck('cuisine_id')->toArray();

                
                
                foreach ($product_variant_attributes as $t_row) {
                    if ( array_key_exists($t_row->attribute_id, $selected_attributes) === FALSE ) {
                        $selected_attributes[$t_row->attribute_id] = [];
                    }
                    if (! in_array($t_row->attribute_values_id, $selected_attributes[$t_row->attribute_id]) ) {
                        $selected_attributes[$t_row->attribute_id][] = $t_row->attribute_values_id;
                    }
                    if (! in_array($t_row->attribute_values_id, $attribute_value_ids) ) {
                        $attribute_value_ids[] = $t_row->attribute_values_id;
                    }
                }
                $product_variations =  ProductModel::getProductVariants($id);

                // LOG: Complete Product Details in Edit Mode
                \Log::info('========================================');
                \Log::info('COMPLETE PRODUCT LOADED FOR EDIT');
                \Log::info('========================================');
                \Log::info('Product ID: ' . $id);
                \Log::info('Product Name: ' . ($product->product_name ?? 'N/A'));
                \Log::info('Product Status: ' . ($product->product_status ?? 'N/A'));
                \Log::info('');

                // Brands
                $editBrands = json_decode($product->product_brand_id ?? '[]', true);
                \Log::info('1. BRANDS (from database):');
                \Log::info('   Raw value: ' . ($product->product_brand_id ?? 'NULL'));
                \Log::info('   Decoded: ' . json_encode($editBrands));
                \Log::info('   Count: ' . (is_array($editBrands) ? count($editBrands) : 0));
                if(is_array($editBrands) && count($editBrands) > 0) {
                    foreach($editBrands as $idx => $brandId) {
                        \Log::info('   [' . $idx . '] Brand ID: ' . $brandId);
                    }
                }
                \Log::info('');

                // Models
                $editModels = json_decode($product->brand_model_id ?? '[]', true);
                \Log::info('2. MODELS (from database):');
                \Log::info('   Raw value: ' . ($product->brand_model_id ?? 'NULL'));
                \Log::info('   Decoded: ' . json_encode($editModels));
                \Log::info('   Count: ' . (is_array($editModels) ? count($editModels) : 0));
                if(is_array($editModels) && count($editModels) > 0) {
                    foreach($editModels as $idx => $modelId) {
                        \Log::info('   [' . $idx . '] Model ID: ' . $modelId);
                    }
                }
                \Log::info('');

                // Options with Years
                $editOptions = json_decode($product->model_option_id ?? '[]', true);
                \Log::info('3. OPTIONS WITH YEARS (from database):');
                \Log::info('   Raw value: ' . ($product->model_option_id ? substr($product->model_option_id, 0, 150) . '...' : 'NULL'));
                \Log::info('   Type: ' . gettype($editOptions));
                if(is_array($editOptions) && count($editOptions) > 0) {
                    \Log::info('   Total options: ' . count($editOptions));
                    foreach($editOptions as $idx => $opt) {
                        \Log::info('   ---');
                        \Log::info('   Option #' . ($idx + 1) . ':');
                        \Log::info('     - Option ID: ' . ($opt['option_id'] ?? 'N/A'));
                        \Log::info('     - Model ID: ' . ($opt['model_id'] ?? 'N/A'));
                        \Log::info('     - Brand ID: ' . ($opt['brand_id'] ?? 'N/A'));
                        \Log::info('     - Start Year: ' . ($opt['start_year'] ?? 'N/A'));
                        \Log::info('     - End Year: ' . ($opt['end_year'] ?? 'N/A'));
                        \Log::info('     - Years Included: ' . json_encode($opt['years'] ?? []));
                        \Log::info('     - Years Count: ' . (isset($opt['years']) ? count($opt['years']) : 0));
                    }
                } else {
                    \Log::info('   No options data in database');
                }
                \Log::info('');

                // Variants
                \Log::info('4. PRODUCT VARIANTS:');
                \Log::info('   Total Variants Found: ' . count($product_variations));
                if(count($product_variations) > 0) {
                    foreach($product_variations as $idx => $variant) {
                        \Log::info('   ---');
                        \Log::info('   Variant #' . ($idx + 1) . ':');

                        // Get variant attributes (Color, Size, etc.) with proper joins
                        $variantAttributes = \DB::table('product_variations')
                            ->join('product_attribute_values', 'product_variations.attribute_values_id', '=', 'product_attribute_values.attribute_values_id')
                            ->join('product_attribute', 'product_variations.attribute_id', '=', 'product_attribute.attribute_id')
                            ->where('product_variations.product_attribute_id', $variant->product_attribute_id)
                            ->select('product_attribute.attribute_name', 'product_attribute_values.attribute_values', 'product_variations.attribute_id', 'product_variations.attribute_values_id')
                            ->orderBy('product_variations.attribute_id', 'asc')
                            ->get();

                        foreach($variantAttributes as $attr) {
                            \Log::info('     - Attribute: ' . ($attr->attribute_name ?? 'N/A') . ' = ' . ($attr->attribute_values ?? 'N/A') . ' (Attr ID: ' . ($attr->attribute_id ?? 'N/A') . ', Value ID: ' . ($attr->attribute_values_id ?? 'N/A') . ')');
                        }

                        // Essential Fields
                        \Log::info('     - Regular Price: ' . ($variant->regular_price ?? 'N/A'));
                        \Log::info('     - Sale Price: ' . ($variant->sale_price ?? 'N/A'));
                        \Log::info('     - Stock Quantity: ' . ($variant->stock_quantity ?? 'N/A'));
                    }
                } else {
                    \Log::info('   No variants found for this product');
                }
                \Log::info('========================================');
                \Log::info('');

                $variantAttributeMaps = []; // Store full attribute mapping for JavaScript
                foreach ($product_variations as $t_variant) {
                    $variantion_attributes = ProductModel::getProductVariationAttributesList($t_variant->product_attribute_id);

                    // Build attribute map: attribute_id => attribute_values_id
                    $variantMap = [];
                    foreach ($variantion_attributes as $t_row) {
                        if ( array_key_exists($t_row->attribute_id, $selected_attributes) === FALSE ) {
                            $selected_attributes[$t_row->attribute_id] = [];
                        }
                        if (! in_array($t_row->attribute_values_id, $selected_attributes[$t_row->attribute_id]) ) {
                            $selected_attributes[$t_row->attribute_id][] = $t_row->attribute_values_id;

                        }
                        if (! in_array($t_row->attribute_values_id, $attribute_value_ids) ) {
                            $attribute_value_ids[] = $t_row->attribute_values_id;
                        }

                        // Store mapping: attribute_id => attribute_values_id
                        $variantMap[$t_row->attribute_id] = $t_row->attribute_values_id;
                    }

                    $variantAttributeMaps[] = $variantMap;
                    $combinations[] = array_column($variantion_attributes, 'attribute_values_id');
                }

                // LOG: Combinations array for JavaScript
                \Log::info('5. COMBINATIONS ARRAY (for JavaScript dropdown population)');
                \Log::info('   Total Combinations: ' . count($combinations));
                foreach ($combinations as $idx => $combo) {
                    \Log::info('   Combination #' . ($idx + 1) . ': ' . json_encode($combo));
                }
                \Log::info('');
                \Log::info('6. VARIANT ATTRIBUTE MAPS (attribute_id => value_id):');
                foreach ($variantAttributeMaps as $idx => $map) {
                    \Log::info('   Variant #' . ($idx + 1) . ': ' . json_encode($map));
                }
                \Log::info('');

                $brand   = Brands::where(['deleted' => 0, 'active' => 1])->get();
                $parent_categories_list = $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0])->get()->toArray();
                $parent_categories_list = Categories::where(['deleted'=>0,'active'=>1])->where('parent_id','!=',0)->get()->toArray();

                $parent_categories = array_column($parent_categories, 'name', 'id');
                asort($parent_categories);
                $category_list = $parent_categories;

                $sub_categories = [];
                foreach ($parent_categories_list as $row) {
                    $sub_categories[$row['parent_id']][$row['id']] = $row['name'];
                }
                $sub_category_list = $sub_categories;
                $attributes = ProductModel:: getProductAttributes();
                $attribute_list = [];
                foreach ($attributes as $row) {
                    if ( !isset($attribute_list[$row->attribute_id]['name']) ) {
                        $attribute_list[$row->attribute_id]['name'] = $row->attribute_name;
                    }
                    $attribute_list[$row->attribute_id]['values'][] = [$row->attribute_values_id, $row->attribute_values];
                }
               $attribute_values = [];
                if ( count($attribute_value_ids) > 0 ) {
                    $result = ProductModel::getAttributeValuesByIds($attribute_value_ids);
                    foreach ($result as $row) {
                        $attribute_values[$row->attribute_values_id] = $row;
                    }
                }
            
            
            }
        }

        $all_features=\App\Models\ProductFeature::get();

        // Load Product Conditions, Suppliers, Manufacturers, Origins, Measurements, and Preorders
        $product_conditions = \App\Models\ProductCondition::where('active', 1)->orderBy('name')->get();
        $product_suppliers = \App\Models\ProductSupplier::where('active', 1)->orderBy('name')->get();
        $product_manufacturers = \App\Models\ProductManufacturer::where('active', 1)->orderBy('name')->get();
        $product_origins = \App\Models\ProductOrigin::where('active', 1)->orderBy('name')->get();
        $product_measurements = \App\Models\ProductMeasurement::where('active', 1)->orderBy('name')->get();
        $product_preorders = \App\Models\ProductPreorder::where('active', 1)->orderBy('name')->get();

        // Get selected values for edit mode
        $product_condition_id = $id && isset($product) ? $product->product_condition_id : '';
        $product_supplier_id = $id && isset($product) ? $product->product_supplier_id : '';
        $product_manufacturer_id = $id && isset($product) ? $product->product_manufacturer_id : '';
        $product_origin_id = $id && isset($product) ? $product->product_origin_id : '';
        $product_preorder_id = $id && isset($product) && property_exists($product, 'product_preorder_id') ? $product->product_preorder_id : '';

        return view('admin.product.create',compact('shipment_and_policies','product_details','prod_features_ids','prod_features','all_features','page_heading','items','mode','category_list','sub_category_list','category_ids','parent_category_id','subcategory_id','child_category_id','brands','brand_model_id','brand_model_ids','model_option_id','model_option_ids','id','active','name','product_name_ar','description','image_path','specs','sellers','seller_user_id','docs','sku','meta_title','meta_keyword','meta_description','product_type','combinations','variantAttributeMaps','product','action','attribute_list','size_chart','selected_attributes','product_variations','attribute_value_ids','attribute_values','regular_price','readonly','sale_price','stock_quantity','input_index','t_variant_allow_backorder','taxable','product_desc','product_desc_full','product_desc_full_arabic','bar_code','product_code','default_category_id','default_attribute_id','brand','pr_code','store_id','stores','product_master','master_product','activity_types','activity_id','p_name','is_food','Cuisines','Cuisines_ids','product_conditions','product_suppliers','product_manufacturers','product_origins','product_measurements','product_preorders','product_condition_id','product_supplier_id','product_manufacturer_id','product_origin_id','product_measurement_id','product_preorder_id','product_weight','product_length','product_width','product_height','product_part_number','minimum_order_quantity','is_wholesale','wholesale_quantity','wholesale_discount_percentage','product_current_price','product_discounted_price','product_stock_quantity','product_tags','product_tags_arabic'));
        //return view('admin.product.create',compact('page_heading','items','mode','category_list','sub_category_list','category_ids','id','active','name','description','image_path','specs','sellers','seller_user_id','docs','sku','meta_title','meta_keyword','meta_description','product_type','combinations','product','action','attribute_list','size_chart','selected_attributes','product_variations','attribute_value_ids','attribute_values','regular_price','readonly','sale_price','stock_quantity','input_index','t_variant_allow_backorder','taxable','product_desc','product_desc_full','bar_code','product_code','default_category_id','default_attribute_id','brand','pr_code','store_id','stores','product_master','master_product','activity_types','activity_id','p_name','is_food','Cuisines','Cuisines_ids'));
    }

    public function get_categories_brands(Request $request){
        $sellers = VendorModel::where(['role'=>'3','users.verified'=>'1','users.deleted'=>'0','users.deleted'=>'0'])
        ->find($request->id);

        $activity_id = $sellers ? $sellers->activity_id : '';
        $category_list = [];
        $cat_view = '';
        $brand_view = '';
        if($activity_id){
            $parent_categories_list = $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0])->get()->toArray();
            $parent_categories_list = Categories::where(['deleted'=>0,'active'=>1])->where('parent_id','!=',0)->get()->toArray();

            $parent_categories = array_column($parent_categories, 'name', 'id');
            asort($parent_categories);
            $category_list = $parent_categories;
            $category_ids = [];

            $sub_categories = [];
            foreach ($parent_categories_list as $row) {
                $sub_categories[$row['parent_id']][$row['id']] = $row['name'];
            }
            $sub_category_list = $sub_categories;
            $id = '';

            $cat_view = view('admin.product.categories',compact('category_list','category_ids','sub_category_list','id'))->render();

            $brand   = Brands::where(['deleted' => 0, 'active' => 1])->get();
            $brand_view = view('admin.product.brands',compact('brand'))->render();
        }
        return  json_encode(['status' => '1','cat_view'=>$cat_view, 'brand_view'=>$brand_view, 'message' => '']);

    }

    public function get_subcategories(Request $request){
        $parent_id = $request->parent_id;
        $subcategories = [];

        if($parent_id){
            // Get only direct children of the parent category
            $subcategories = Categories::where(['deleted'=>0,'active'=>1, 'parent_id' => $parent_id])
                ->orderBy('sort_order', 'asc')
                ->get()
                ->map(function($cat) {
                    return [
                        'id' => $cat->id,
                        'name' => $cat->name,
                        'name_ar' => $cat->name_ar
                    ];
                })
                ->toArray();
        }

        return json_encode(['status' => '1', 'subcategories' => $subcategories, 'message' => '']);
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function add_product(Request $request)
    {


        $status  = "0";
        $message = "";
        $o_data  = [];
        $errors  = [];
        $redirectUrl = '';
        $id      = $request->id;
        $p_name_text = 'Product';

        if(request()->is_activity){
            $p_name_text = 'Dish';
        }

        // LOG: Detailed Brand, Model, and Options data
        \Log::info('========================================');
        \Log::info('DETAILED BRANDS, MODELS & OPTIONS DATA');
        \Log::info('========================================');

        // Brands
        $brandsReceived = $request->brands ?? [];
        \Log::info('1. BRANDS (Multiple Selection):');
        \Log::info('   Raw value: ' . json_encode($brandsReceived));
        \Log::info('   Type: ' . gettype($brandsReceived));
        \Log::info('   Count: ' . (is_array($brandsReceived) ? count($brandsReceived) : 0));
        if(is_array($brandsReceived) && count($brandsReceived) > 0) {
            foreach($brandsReceived as $idx => $brandId) {
                \Log::info('   [' . $idx . '] Brand ID: ' . $brandId);
            }
        }

        // Models
        $modelsReceived = $request->brand_model_ids ?? [];
        \Log::info('2. MODELS (Multiple Selection):');
        \Log::info('   Raw value: ' . json_encode($modelsReceived));
        \Log::info('   Type: ' . gettype($modelsReceived));
        \Log::info('   Count: ' . (is_array($modelsReceived) ? count($modelsReceived) : 0));
        if(is_array($modelsReceived) && count($modelsReceived) > 0) {
            foreach($modelsReceived as $idx => $modelId) {
                \Log::info('   [' . $idx . '] Model ID: ' . $modelId);
            }
        }

        // Individual brand model arrays
        \Log::info('3. BRAND-SPECIFIC MODEL SELECTIONS:');
        foreach($request->all() as $key => $value) {
            if(preg_match('/^brand_(\d+)_model_ids$/', $key, $matches)) {
                $brandId = $matches[1];
                \Log::info('   Brand ' . $brandId . ' Models: ' . json_encode($value));
            }
        }

        // Options with Years
        $optionsReceived = $request->model_option_ids ?? null;
        \Log::info('4. OPTIONS WITH YEARS (Start Year, End Year, Years Included):');
        \Log::info('   Raw value: ' . ($optionsReceived ? substr($optionsReceived, 0, 200) . '...' : 'NULL'));
        \Log::info('   Type: ' . gettype($optionsReceived));

        if($optionsReceived) {
            $optionsDecoded = json_decode($optionsReceived, true);
            if(is_array($optionsDecoded)) {
                \Log::info('   Successfully decoded as array');
                \Log::info('   Total options: ' . count($optionsDecoded));
                foreach($optionsDecoded as $idx => $opt) {
                    \Log::info('   ---');
                    \Log::info('   Option #' . ($idx + 1) . ':');
                    \Log::info('     - Option ID: ' . ($opt['option_id'] ?? 'N/A'));
                    \Log::info('     - Model ID: ' . ($opt['model_id'] ?? 'N/A'));
                    \Log::info('     - Brand ID: ' . ($opt['brand_id'] ?? 'N/A'));
                    \Log::info('     - Start Year: ' . ($opt['start_year'] ?? 'N/A'));
                    \Log::info('     - End Year: ' . ($opt['end_year'] ?? 'N/A'));
                    \Log::info('     - Years Included: ' . json_encode($opt['years'] ?? []));
                    \Log::info('     - Years Count: ' . (isset($opt['years']) ? count($opt['years']) : 0));
                }
            } else {
                \Log::info('   Failed to decode as JSON array');
            }
        } else {
            \Log::info('   No options data received (user did not select years)');
        }

        \Log::info('========================================');
        \Log::info('');


        $rules   = [
            //'seller_id'      => 'required',
            'product_name'      => 'required',
            'product_name_ar'   => 'required',
            'parent_category_id'    => 'required',
            'subcategory_id'    => 'required',
            'product_part_number' => [
                'required',
                \Illuminate\Validation\Rule::unique('product', 'product_part_number')->ignore($id),
            ],

        ];

        if($id==''){
           // $rules['product_image'] = 'required';
        }
        // dd( $request->all()['croped_images']);
        if ($request->hasFile('product_video')) {
            $rules['product_video'] = 'file|mimes:mp4,webm,mov|max:51200'; // Max 50MB
        }

        $validator = Validator::make($request->all(),$rules,
        [
            //'seller_id.required' => 'Seller required',
            'parent_category_id.required' => 'Category required',
            'subcategory_id.required' => 'Subcategory required',
            'product_image.image' => 'should be in image format (.jpg,.jpeg,.png)',
            'product_video.max' => 'Video must not exceed 50MB',
            'product_video.mimes' => 'Only MP4, WebM, MOV formats are allowed',
            'product_part_number.required' => 'Product Part Number is required',
            'product_part_number.unique' => 'This Product Part Number already exists. Please use a different one.',

        ]);
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
            \Log::error('========== VALIDATION FAILED ==========');
            \Log::error('Validation Errors: ', $errors->toArray());
        }else{
            $input = $request->all();

            $specs = $request->spec;
            $specs_ar = $request->spec_ar;

            // Handle category and subcategory
            $category_ids = [];
            if($request->parent_category_id) {
                $category_ids[] = $request->parent_category_id;
            }
            if($request->subcategory_id) {
                $category_ids[] = $request->subcategory_id;
            }
            if($request->child_category_id) {
                $category_ids[] = $request->child_category_id;
            }

            if($id) {
                $productDetails = ProductModel::getProductInfo($id);
                $productDetails = $productDetails[0];
                $action ="edit";
                $product_type = 2; // Always use variant mode
                $videoPath =$productDetails->video;

            } else {
                $action = "add";
                $product_type = 2; // Always use variant mode
                $videoPath = "";
            }
         
            if ($request->hasFile('product_video')) {
                
                $videoandthumb = $this->verifyAndStoreVideo($request, 'product_video',config("global.product_image_upload_dir"));
                if ($videoandthumb) {

                    $videoPath = $videoandthumb['video'];
                   $thumbnailPath =  $videoandthumb['thumbnail'];
                   
                }else{
                    $thumbnailPath = "";
                    $videoPath = "";
                }
            }else{
                $thumbnailPath = "";
                $videoPath = "";
            }
            if ($request->input('delete_product_video') == '1') {
                // Set video to empty in data array
                $videoPath = "";
                $thumbnailPath = "";
            }
          



            $ins   = [
                'name'          => $request->product_name,//ProductMasterModel::find($request->product_name)->name,
                'updated_on'    => gmdate('Y-m-d H:i:s'),
                'updated_by'    => session("user_id"),
                //'seller_user_id'=> $request->seller_id,
                'active'        => $request->active,
                'description'   => $request->description,
                //'video'         => $videoPath,
                'product_brand_id'=> $request->brand??0
            ];
            
          

            $button_counter = $request->button_counter;
            $spec_doc_ins = [];

            for ($i = 1; $i <= $button_counter; $i++) {
                if ($file = $request->file("spec_doc_image_" . $i)) {
                    $file_name = "";
                    $imageuploaded = $this->verifyAndStoreImage($request,"spec_doc_image_" . $i,config("global.product_image_upload_dir"));
                    if($imageuploaded!="") {
                       $file_name = $imageuploaded; 
                    }
                   
                    $spec_doc_ins[] = ['title' => $request->{"spec_doc_title_$i"}, 'doc_path' => $file_name];
                }
            }
            
            $specifications = [];

            $categories = $category_ids;

            if (! empty($categories) ) {
                $all_categories = ProductModel::getCategoriesCondition($categories);
                $all_categories = array_column($all_categories, 'category_parent_id', 'category_id');
                foreach ($categories as $t_cat) {
                    $p_cat_id = $all_categories[$t_cat] ?? 0;
                    do {
                        if ( $p_cat_id > 0) {
                            $categories[] = $p_cat_id;
                            $p_cat_id = $all_categories[$p_cat_id] ?? 0;
                        }
                    } while ( $p_cat_id > 0 );
                }
                $categories = array_filter($categories);
                $categories = array_unique($categories);
            } 

           
           
            $vendor_id = $request->seller_id ?? auth()->id();
            $vendor = VendorModel::find($vendor_id);
            $activity_id = $vendor ? $vendor->activity_id : 1;

            // Handle Feature Image Upload
            $featureImagePath = '';
            if ($id && isset($productDetails)) {
                $featureImagePath = $productDetails->feature_image ?? '';
            }
            if ($request->hasFile('feature_image')) {
                $featureImagePath = $this->verifyAndStoreImage($request, 'feature_image', config("global.product_image_upload_dir"));
            }

            // Handle Gallery Images Upload
            $galleryImagesList = [];
            if ($id && isset($productDetails) && !empty($productDetails->gallery_images)) {
                $galleryImagesList = explode(',', $productDetails->gallery_images);
            }

            $gallery_image_counter = $request->gallery_image_counter ?? 0;
            for ($i = 0; $i < $gallery_image_counter; $i++) {
                if ($file = $request->file("gallery_images_" . $i)) {
                    $imageuploaded = $this->verifyAndStoreImage($request, "gallery_images_" . $i, config("global.product_image_upload_dir"));
                    if ($imageuploaded != "") {
                        $galleryImagesList[] = $imageuploaded;
                    }
                }
            }
            $galleryImagesPath = !empty($galleryImagesList) ? implode(',', $galleryImagesList) : '';

            // Handle multiple brands - store as JSON array
            $brandsArray = $request->brands ?? [];
            $brandIdForLegacy = !empty($brandsArray) ? $brandsArray[0] : 0; // First brand for backward compatibility

            $data = [
                'product' => [
                    'product_type' => $product_type??0,
                    'product_name' => $request->product_name,//ProductMasterModel::find($request->product_name)->name,
                    'product_part_number' => $request->product_part_number ?? null,
                    'minimum_order_quantity' => $request->minimum_order_quantity ?? 1,
                    'is_wholesale' => !empty($request->is_wholesale) ? 1 : 0,
                    'wholesale_quantity' => !empty($request->wholesale_quantity) ? $request->wholesale_quantity : null,
                    'wholesale_discount_percentage' => !empty($request->wholesale_discount_percentage) ? $request->wholesale_discount_percentage : null,
                    'video'         => isset($videoPath)?$videoPath:'',
                    'thumbnail'         => $thumbnailPath,
                    'feature_image' => $featureImagePath,
                    'gallery_images' => $galleryImagesPath,
                    'product_name_ar' => $request->product_name_ar,
                    'product_desc_full' => $request->product_full_descr,
                    'product_desc_full_arabic' => $request->product_desc_full_arabic,
                    'product_desc_short' => $request->product_desc,
                    'buy_return_policy' => $request->buy_return_policy,
                    'buy_return_policy_arabic' => $request->buy_return_policy_arabic,
                    'product_desc_short_arabic' => $request->product_desc_arabic,
                    'product_vender_id' => auth()->id(),
                    'meta_title' => $request->meta_title??0,
                    'meta_keyword' => $request->meta_keyword??0,
                    'meta_description'    => $request->meta_description??0,
                    'default_category_id' => $request->default_category_id??0,
                    'product_brand_id'    => !empty($brandsArray) ? json_encode($brandsArray) : null, // Store as JSON array
                    'brand_model_id'      => !empty($request->brand_model_ids) ? json_encode($request->brand_model_ids) : null,
                    'model_option_id'     => $request->model_option_ids ?? null,
                    'product_condition_id' => $request->product_condition_id ?? null,
                    'product_supplier_id'  => $request->product_supplier_id ?? null,
                    'product_manufacturer_id' => $request->product_manufacturer_id ?? null,
                    'product_origin_id'    => $request->product_origin_id ?? null,
                    'product_preorder_id'  => $request->product_preorder_id ?? null,
                    'weight'               => $request->product_weight ?? null,
                    'length'               => $request->product_length ?? null,
                    'width'                => $request->product_width ?? null,
                    'height'               => $request->product_height ?? null,
                    'product_measurement_id' => $request->product_measurement_id ?? null,
                    'product_current_price' => !empty($request->product_current_price) ? $request->product_current_price : null,
                    'product_discounted_price' => !empty($request->product_discounted_price) ? $request->product_discounted_price : null,
                    'product_stock_quantity' => !empty($request->product_stock_quantity) ? $request->product_stock_quantity : null,
                    
                    'product_tags' => $request->product_tags ?? null,
                    'product_tags_arabic' => $request->product_tags_arabic ?? null,
                    'featured'            => $request->featured ?? 0,
                    'recommended'         => $request->recommended ?? 0,
                    // 'master_product'      => $request->product_name ?? 0,
                    'boxcount'            => $request->boxcount?? "0",
                    'activity_id'=> $activity_id ?: 1,
                    'shipment_and_policies'=>$request->shipment_and_policies,
                    'new_arrival'=>$request->new_arrival??0,
                    'trending'=>$request->trending??0,
                    'home_decor'=>$request->home_decor,
                    'fashion'=>$request->fashion,
                    'extra_info'=>$request->extra_info,
                    'extra_info_title'=>$request->extra_info_title,
                    'product_video_url'=>$request->product_video_url ?? null
                ],
                'product_category' => $categories,
                'features'=>$request->feature_ids,
                'specifications' => $request->spec,
                'specifications_ar' => $request->spec_ar,
                'product_detail' => $request->product_detail,
                'items' => $request->item,
                'cuisines' => $request->cuisines,
            ];

            if($product_type!=1) {

              //  $data['product']['default_attribute_id'] = $request->default_attribute_selected;
            }

            if ( !$id) {
                $action_date =  date('Y-m-d H:i:s');
                $data['product']['product_vender_id'] = auth()->id();
                $data['product']['product_created_by'] = auth()->id();
                $data['product']['created_at'] = $action_date;
                $data['product']['product_unique_iden'] = -1;
                $data['product']['product_status'] = 0;
                $data['product']['product_vendor_status'] = 0;
                $data['product']['product_deleted'] = 0;
                $data['product']['product_variation_type'] = 1;
                $data['product']['product_taxable'] = 1;
            } else  {
                unset($data['product']['product_type']);
                $data['product']['product_updated_by'] = auth()->id();
                $data['product']['updated_at'] = date('Y-m-d H:i:s');
            }
            $data['product']['product_status'] = $request->active;;

            if ( $product_type == 1 ) {
                // Prepending current images
                if ( $action == 'edit' ) {
                   // array_unshift($imageFiles['simple'], $product->image);
                }  
                $product_simple_image= $request->product_simple_image;


               
                $imagesList = []; 
                if($id) {
                    if(!empty($productDetails->image))
                    {
                    $imagesList = explode(",",$productDetails->image);
                    }
                }
                for ($i = 0; $i < $request->image_counter; $i++) {
                    if ($file = $request->file("product_simple_image_" . $i)) {
                        $file_name = "";
                        $imageuploaded = $this->verifyAndStoreImage($request,"product_simple_image_" . $i,config("global.product_image_upload_dir"));
                        if($imageuploaded!="") {
                           $file_name = $imageuploaded; 
                        }
                        
                        $imagesList[] = $file_name; 
                    }
                } 
                if($request->croped_images){
                    foreach (explode('data:', $request->all()['croped_images']) as $key => $croped_file) {
                        $file_name = "";
                        $imageuploaded = $this->verifyAndStoreImage($request,"croped_images",config("global.product_image_upload_dir"),$croped_file);
                        if($imageuploaded!="") {
                           $file_name = $imageuploaded; 
                            $imagesList[] = $file_name; 
                        }
                    }
                }   
                    // dd('asdsad',$imagesList);
                
                
                if(!empty($imagesList)) {
                    $data['product']['image'] = trim(implode(',', $imagesList), ',');
                } 
                
                $size_chart = $request->size_chart_old;
                if($request->file("size_chart")){
                    $response = image_upload($request,'products','size_chart');
                    if($response['status']){
                        $size_chart = $response['link'];
                    }
                } 

                $data['product_simple_variant'] = [
                    'regular_price' => $request->regular_price,
                    'sale_price' => $request->sale_price,
                    'stock_quantity' => $request->stock_quantity,  
                    'product_desc' => $request->product_desc,
                    'taxable' => $request->taxablesingle ?? 0,
                    'product_full_descr' => $request->product_full_descr,
                    'barcode' => $request->bar_code,
                    'pr_code'  => $request->product_code,
                    'weight'   => $request->weight,
                    'length'   => $request->length,
                    'height'   => $request->height,
                    'width'    => $request->width,
                    'image'    => implode(",",$imagesList),
                    'size_chart'=> $size_chart
                ]; 

            } else  {
                    // New variant structure with 2 attributes
                    $variant_attribute_id = $request->product_variant_attribute_id;
                    $variant_regular_price =  $request->product_variant_regular_price ;
                    $variant_sale_price =  $request->product_variant_sale_price;
                    $variant_stock_quantity =  $request->product_variant_stock_qty;
                    $variant_allow_backorder =   $request->product_variant_allow_backorder ?? [];
                    $variant_taxable =   $request->taxable ?? [];

                    // New: Get the 2 attribute values per variant
                    $variant_attribute_1 = $request->product_variant_attribute_1 ?? [];
                    $variant_attribute_2 = $request->product_variant_attribute_2 ?? [];
                    $variant_attribute_1_id = $request->product_variant_attribute_1_id ?? [];
                    $variant_attribute_2_id = $request->product_variant_attribute_2_id ?? [];

                    $variant_attribute_values =  $request->product_variant_attribute_values ?? [];
                    $variant_short_desc =  $request->product_variant_short_desc ?? [];
                    $variant_full_desc =  $request->product_full_descr ?? [];
                    $variant_barcode =  $request->product_variant_barcode ?? [];
                    $variant_product_code =  $request->product_variant_product_code ?? [];
                    $variant_weight    =  $request->weight_variant ?? [];
                    $variant_length    =  $request->length_variant ?? [];
                    $variant_width     =  $request->width_variant ?? [];
                    $variant_height    =  $request->height_variant ?? [];
                    $default_attribute =  $request->default_attribute_id ?? [];
                    $variant_size_chart=  $request->size_chart_attr ?? [];
                    $variant_size_chart_old=  $request->size_chart_attr_old ?? [];

                    // dd($request->default_attribute_id);
                    


                
                    $imagesList = [];
                    if($request->product_variant_attribute_id){
                        for($i = 0 ; $i < count($request->product_variant_attribute_id) ;$i++) {
                             $fname = "product_variant_image_" . $i;
                           // print_r($request->$fname);
                            if(1) { 
                                $tname = "image_counter_".$i;
                                for ($k = 0; $k < $request->$tname; $k++) {
                                    $tt_name = $fname."_".$k;
                                   
                                    if ($file = $request->$tt_name) {
                                        $file_name = "";
                                        $imageuploaded = $this->verifyAndStoreImage($request,$tt_name,config("global.product_image_upload_dir"));
                                        if($imageuploaded!="") {
                                           
                                           $imagesList[$i][] = $imageuploaded ;
                                        }
                                    }
                                }
                            }
                            if($request->croped_image){
                                // dd(explode('data:', $request->croped_image[$i]));
                                foreach (explode('data:', $request->croped_image[$i]) as $key => $croped_file) {
                                    $file_name = "";
                                    $imageuploaded = $this->verifyAndStoreImage($request,"croped_image",config("global.product_image_upload_dir"),$croped_file);
                                    if($imageuploaded!="") {
                                       $imagesList[$i][] = $imageuploaded ;
                                    }
                                }
                            }

                        } 
                            // dd($imagesList);  
                    }
                    if($variant_regular_price){
                        for ( $vi = 0; $vi < count($variant_regular_price); $vi++ ) {

                            //size chart image
                           $size_chart_attr_file = $variant_size_chart_old[$vi] ?? '';
                           if(!empty($variant_size_chart[$vi]))
                           {
                             $destinationPath = 'uploads/products/';
                             $size_chart_attr = time().$variant_size_chart[$vi]->getClientOriginalName();
                             $variant_size_chart[$vi]->move($destinationPath, $size_chart_attr);
                             $size_chart_attr_file = $destinationPath.$size_chart_attr;
                           }

                            //size chart image END

                            // Build attribute_values array from the 2 selected attributes
                            $attr_values_for_variant = [];
                            if(!empty($variant_attribute_1[$vi])) {
                                $attr_values_for_variant[] = $variant_attribute_1[$vi];
                            }
                            if(!empty($variant_attribute_2[$vi])) {
                                $attr_values_for_variant[] = $variant_attribute_2[$vi];
                            }

                            // Convert empty strings to null/0 for numeric fields
                            $regular_price = isset($variant_regular_price[$vi]) && $variant_regular_price[$vi] !== '' ? $variant_regular_price[$vi] : 0;
                            $sale_price = isset($variant_sale_price[$vi]) && $variant_sale_price[$vi] !== '' ? $variant_sale_price[$vi] : 0;
                            $stock_quantity = isset($variant_stock_quantity[$vi]) && $variant_stock_quantity[$vi] !== '' ? $variant_stock_quantity[$vi] : 0;

                            $t_attribute = [
                                'regular_price' => $regular_price,
                                'sale_price' => $sale_price,
                                'stock_quantity' => $stock_quantity,
                                'allow_back_order' => $variant_allow_backorder[$vi] ?? 0,
                                'taxable' => $variant_taxable[$vi] ?? 1,
                                'image' => implode( ',', ($imagesList[$vi] ?? []) ),
                                'attribute_values' => $attr_values_for_variant, // Use the 2 attributes
                                 'product_desc' => $variant_short_desc[$vi] ?? '',
                                 'product_full_descr' => is_array($variant_full_desc) ? ($variant_full_desc[$vi] ?? '') : $variant_full_desc,
                                 'barcode' => $variant_barcode[$vi] ?? '',
                                 'pr_code' => $variant_product_code[$vi] ?? '',
                                 'default_attribute_id' => $default_attribute[$vi] ?? '',
                                 'weight'  => $variant_weight[$vi] ?? 0,
                                 'length'  => $variant_length[$vi] ?? 0,
                                 'width'   => $variant_width[$vi] ?? 0,
                                 'height'      => $variant_height[$vi] ?? 0,
                                 'size_chart'  => $size_chart_attr_file,
                            ];


                            if ( $action == 'edit' && !empty($variant_attribute_id) ) {
                                $t_attribute['product_attribute_id'] = $variant_attribute_id[$vi] ?? 0;

                                $t_attribute['default_attribute_id'] = isset($default_attribute[0]) && $default_attribute[0] == $variant_attribute_id[$vi] ? $default_attribute[0] : '';

                                if ( $t_attribute['product_attribute_id'] > 0 ) {
                                    $t_variant_row = ProductModel:: getProductVariants($id, $t_attribute['product_attribute_id']);
                                    if (! empty($t_variant_row) && !empty($t_attribute['image']) ) {
                                        $t_attribute['image'] = trim(implode(',', ($imagesList[$vi] ?? [])), ',');
                                    }
                                }
                            }
                            $data['product_multi_variant'][] = $t_attribute;
                        }
                    }


            }

            if (isset($data['product_multi_variant']) && count($data['product_multi_variant']) > 0) {
                // Auto-set product_type to 2 (variable) if variants exist
                if ($id) { // For update mode
                    $data['product']['product_type'] = 2;
                }
            } else {
                // Auto-set product_type to 1 (simple) if no variants exist
                if (!$id) { // For create mode (new products)
                    $data['product']['product_type'] = 1;
                } else { // For update mode
                    $data['product']['product_type'] = 1;
                }
            }

            // dd($default_attribute,$data['product_multi_variant']);
            if($id){
                $ret = 1;
                $data['product']['updated_at'] = date('Y-m-d H:i:s');

                // LOG: Data being passed to update_product
                \Log::info('========================================');
                \Log::info('UPDATING DATABASE (EDIT MODE)');
                \Log::info('========================================');
                \Log::info('Product ID: ' . $id);
                \Log::info('Product Brand ID (will be updated): ' . json_encode($data['product']['product_brand_id'] ?? 'NOT SET'));
                \Log::info('Brand Model ID (will be updated): ' . json_encode($data['product']['brand_model_id'] ?? 'NOT SET'));
                \Log::info('Model Option ID (will be updated): ' . ($data['product']['model_option_id'] ? substr($data['product']['model_option_id'], 0, 200) . '...' : 'NOT SET'));
                \Log::info('========================================');
                \Log::info('');

                $ret = ProductModel::update_product($id,$data['product'],$data['product_category'],$data['specifications'],$data['items'],$spec_doc_ins,$data);

                if($ret){
                    $status = "1";
                    $message= $p_name_text." updated successfully";

                    // LOG 2: Product after saving - Detailed format
                    $savedProduct = ProductModel::where('id', $id)->first();

                    if($savedProduct) {
                        \Log::info('========================================');
                        \Log::info('DETAILED BRANDS, MODELS & OPTIONS DATA AFTER SAVING');
                        \Log::info('========================================');

                        // Brands from DB
                        $savedBrands = json_decode($savedProduct->product_brand_id, true) ?? [];
                        \Log::info('1. BRANDS (Multiple Selection) - SAVED IN DATABASE:');
                        \Log::info('   Raw value: ' . $savedProduct->product_brand_id);
                        \Log::info('   Type: ' . gettype($savedBrands));
                        \Log::info('   Count: ' . (is_array($savedBrands) ? count($savedBrands) : 0));
                        if(is_array($savedBrands) && count($savedBrands) > 0) {
                            foreach($savedBrands as $idx => $brandId) {
                                \Log::info('   [' . $idx . '] Brand ID: ' . $brandId);
                            }
                        }

                        // Models from DB
                        $savedModels = json_decode($savedProduct->brand_model_id, true) ?? [];
                        \Log::info('2. MODELS (Multiple Selection) - SAVED IN DATABASE:');
                        \Log::info('   Raw value: ' . $savedProduct->brand_model_id);
                        \Log::info('   Type: ' . gettype($savedModels));
                        \Log::info('   Count: ' . (is_array($savedModels) ? count($savedModels) : 0));
                        if(is_array($savedModels) && count($savedModels) > 0) {
                            foreach($savedModels as $idx => $modelId) {
                                \Log::info('   [' . $idx . '] Model ID: ' . $modelId);
                            }
                        }

                        // Options from DB
                        $savedOptions = json_decode($savedProduct->model_option_id, true) ?? [];
                        \Log::info('3. OPTIONS WITH YEARS - SAVED IN DATABASE:');
                        \Log::info('   Raw value: ' . ($savedProduct->model_option_id ? substr($savedProduct->model_option_id, 0, 200) . '...' : 'NULL'));
                        \Log::info('   Type: ' . gettype($savedOptions));

                        if(is_array($savedOptions) && count($savedOptions) > 0) {
                            \Log::info('   Successfully decoded as array');
                            \Log::info('   Total options: ' . count($savedOptions));
                            foreach($savedOptions as $idx => $opt) {
                                \Log::info('   ---');
                                \Log::info('   Option #' . ($idx + 1) . ':');
                                \Log::info('     - Option ID: ' . ($opt['option_id'] ?? 'N/A'));
                                \Log::info('     - Model ID: ' . ($opt['model_id'] ?? 'N/A'));
                                \Log::info('     - Brand ID: ' . ($opt['brand_id'] ?? 'N/A'));
                                \Log::info('     - Start Year: ' . ($opt['start_year'] ?? 'N/A'));
                                \Log::info('     - End Year: ' . ($opt['end_year'] ?? 'N/A'));
                                \Log::info('     - Years Included: ' . json_encode($opt['years'] ?? []));
                                \Log::info('     - Years Count: ' . (isset($opt['years']) ? count($opt['years']) : 0));
                            }
                        } else {
                            \Log::info('   No options saved in database');
                        }

                        \Log::info('========================================');
                        \Log::info('');
                    }
                }else{
                    $message = "Something went wrong please try again";
                }
            } else{
                // LOG: Data being passed to addProductByVendor
                \Log::info('========================================');
                \Log::info('SAVING TO DATABASE (CREATE MODE)');
                \Log::info('========================================');
                \Log::info('Product Brand ID (will be saved): ' . json_encode($data['product']['product_brand_id'] ?? 'NOT SET'));
                \Log::info('Brand Model ID (will be saved): ' . json_encode($data['product']['brand_model_id'] ?? 'NOT SET'));
                \Log::info('Model Option ID (will be saved): ' . ($data['product']['model_option_id'] ? substr($data['product']['model_option_id'], 0, 200) . '...' : 'NOT SET'));
                \Log::info('Product Name: ' . ($data['product']['product_name'] ?? 'NOT SET'));
                \Log::info('========================================');
                \Log::info('');

                $ret = ProductModel::addProductByVendor($data);

                // LOG: Return value from addProductByVendor
                \Log::info('========================================');
                \Log::info('Product ID returned from addProductByVendor: ' . $ret);
                \Log::info('========================================');
                \Log::info('');

                if($ret){
                    $status = "1";
                    $message= $p_name_text." saved successfully";

                    // LOG 2: Product after saving - Detailed format
                    if($ret && is_numeric($ret)) {
                        $savedProduct = ProductModel::where('id', $ret)->first();

                        if($savedProduct) {
                            \Log::info('========================================');
                            \Log::info('DETAILED BRANDS, MODELS & OPTIONS DATA AFTER SAVING');
                            \Log::info('========================================');

                            // Brands from DB
                            $savedBrands = json_decode($savedProduct->product_brand_id, true) ?? [];
                            \Log::info('1. BRANDS (Multiple Selection) - SAVED IN DATABASE:');
                            \Log::info('   Raw value: ' . $savedProduct->product_brand_id);
                            \Log::info('   Type: ' . gettype($savedBrands));
                            \Log::info('   Count: ' . (is_array($savedBrands) ? count($savedBrands) : 0));
                            if(is_array($savedBrands) && count($savedBrands) > 0) {
                                foreach($savedBrands as $idx => $brandId) {
                                    \Log::info('   [' . $idx . '] Brand ID: ' . $brandId);
                                }
                            }

                            // Models from DB
                            $savedModels = json_decode($savedProduct->brand_model_id, true) ?? [];
                            \Log::info('2. MODELS (Multiple Selection) - SAVED IN DATABASE:');
                            \Log::info('   Raw value: ' . $savedProduct->brand_model_id);
                            \Log::info('   Type: ' . gettype($savedModels));
                            \Log::info('   Count: ' . (is_array($savedModels) ? count($savedModels) : 0));
                            if(is_array($savedModels) && count($savedModels) > 0) {
                                foreach($savedModels as $idx => $modelId) {
                                    \Log::info('   [' . $idx . '] Model ID: ' . $modelId);
                                }
                            }

                            // Options from DB
                            $savedOptions = json_decode($savedProduct->model_option_id, true) ?? [];
                            \Log::info('3. OPTIONS WITH YEARS - SAVED IN DATABASE:');
                            \Log::info('   Raw value: ' . ($savedProduct->model_option_id ? substr($savedProduct->model_option_id, 0, 200) . '...' : 'NULL'));
                            \Log::info('   Type: ' . gettype($savedOptions));

                            if(is_array($savedOptions) && count($savedOptions) > 0) {
                                \Log::info('   Successfully decoded as array');
                                \Log::info('   Total options: ' . count($savedOptions));
                                foreach($savedOptions as $idx => $opt) {
                                    \Log::info('   ---');
                                    \Log::info('   Option #' . ($idx + 1) . ':');
                                    \Log::info('     - Option ID: ' . ($opt['option_id'] ?? 'N/A'));
                                    \Log::info('     - Model ID: ' . ($opt['model_id'] ?? 'N/A'));
                                    \Log::info('     - Brand ID: ' . ($opt['brand_id'] ?? 'N/A'));
                                    \Log::info('     - Start Year: ' . ($opt['start_year'] ?? 'N/A'));
                                    \Log::info('     - End Year: ' . ($opt['end_year'] ?? 'N/A'));
                                    \Log::info('     - Years Included: ' . json_encode($opt['years'] ?? []));
                                    \Log::info('     - Years Count: ' . (isset($opt['years']) ? count($opt['years']) : 0));
                                }
                            } else {
                                \Log::info('   No options saved in database');
                            }

                            \Log::info('========================================');
                            \Log::info('');
                        }
                    }
                }else{
                    $message = "Something went wrong please try again";
                }
            }


        }

        if (!empty($errors)) {
            \Log::error('Errors: ', is_array($errors) ? $errors : $errors->toArray());
        }

        echo json_encode(['status'=>$status,'message'=>$message,'errors'=>$errors]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        exit;
        //
        $combinations = [];
        $product = ProductModel::find($id);  //print_r($product);
        $brand   = Brands::where(['deleted' => 0, 'active' => 1])->get();
        $action = "edit";
        if($product){
            $docs = ProductDocsModel::where('product_id',$id)->get()->toArray();
            $page_heading = "Edit Product";
            $mode         = "edit";
            $category_ids = [];
            $readonly = ($product->product_status == 1 ) ? TRUE : FALSE;
            $product_type = $product->product_type;
            $sku = $product->product_unique_iden;
            $meta_title     = $product->meta_title;
            $meta_keyword   = $product->meta_keyword;
            $meta_description = $product->meta_description;
            $active       = $product->active;
            $name         = $product->product_name;
            $description  = $product->product_desc_full;
            $image_path   = $product->image_path;
            $seller_user_id = $product->product_vender_id;
            $selected_attributes = [];
            $regular_price =$product->regular_price;

            $pr_code = $product->pr_code;
            $sale_price = $product->sale_price;
            $sellers = Users::select('res_users.id', 'display_name','business_name')->join('res_users_groups', 'res_users_groups.user_id', '=', 'res_users.id')
            ->join('res_groups', 'res_groups.id', '=', 'res_users_groups.group_id')
            ->where('res_groups.name', 'seller')
            ->get();
            $product_categories = ProductModel::get_product_categories($id);
            $category_ids       = array_column($product_categories,'category_id');
            $specs              = ProductModel::get_product_specs($id);
            $items              = ProductModel::get_product_items($id);
         
            $items              = ProductModel::get_product_items($id);
         
            $attribute_value_ids = [];  
            $product_variant_attributes = ProductModel::getProductVariationAttributes($id);

            foreach ($product_variant_attributes as $t_row) {
                if ( array_key_exists($t_row->attribute_id, $selected_attributes) === FALSE ) {
                    $selected_attributes[$t_row->attribute_id] = [];
                }
                if (! in_array($t_row->attribute_values_id, $selected_attributes[$t_row->attribute_id]) ) {
                    $selected_attributes[$t_row->attribute_id][] = $t_row->attribute_values_id;
                }
                if (! in_array($t_row->attribute_values_id, $attribute_value_ids) ) {
                    $attribute_value_ids[] = $t_row->attribute_values_id;
                }
            }
            $product_variations =  ProductModel::getProductVariants($id); 

            foreach ($product_variations as $t_variant) {
                $variantion_attributes = ProductModel::getProductVariationAttributesList($t_variant->product_attribute_id);   
                foreach ($variantion_attributes as $t_row) {                    
                    if ( array_key_exists($t_row->attribute_id, $selected_attributes) === FALSE ) {
                        $selected_attributes[$t_row->attribute_id] = [];
                    }
                    if (! in_array($t_row->attribute_values_id, $selected_attributes[$t_row->attribute_id]) ) {
                        $selected_attributes[$t_row->attribute_id][] = $t_row->attribute_values_id;
                        
                    }
                    if (! in_array($t_row->attribute_values_id, $attribute_value_ids) ) {
                        $attribute_value_ids[] = $t_row->attribute_values_id;
                    }
                }   
                $combinations[] =  array_column($variantion_attributes, 'attribute_values_id');
            }
            
            $parent_categories_list = $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0])->get()->toArray();
            $parent_categories_list = Categories::where(['deleted'=>0,'active'=>1])->where('parent_id','!=',0)->get()->toArray();

            $parent_categories = array_column($parent_categories, 'name', 'id');
            asort($parent_categories);
            $category_list = $parent_categories;

            $sub_categories = [];
            foreach ($parent_categories_list as $row) {
                $sub_categories[$row['parent_id']][$row['id']] = $row['name'];
            }
            $sub_category_list = $sub_categories;
            $attributes = ProductModel:: getProductAttributes();
            $attribute_list = [];
            foreach ($attributes as $row) {
                if ( !isset($attribute_list[$row->attribute_id]['name']) ) {
                    $attribute_list[$row->attribute_id]['name'] = $row->attribute_name;
                }
                $attribute_list[$row->attribute_id]['values'][] = [$row->attribute_values_id, $row->attribute_values];
            }
           $attribute_values = [];
            if ( count($attribute_value_ids) > 0 ) {
                $result = ProductModel::getAttributeValuesByIds($attribute_value_ids);
                foreach ($result as $row) {
                    $attribute_values[$row->attribute_values_id] = $row;
                }
            }
            
            return view('admin.product.create',compact('page_heading','mode','category_list','sub_category_list','category_ids','id','active','name','description','image_path','specs','sellers','seller_user_id','docs','sku','meta_title','meta_keyword','meta_description','product_type','combinations','product','action','attribute_list','selected_attributes','product_variations','attribute_value_ids','attribute_values','regular_price','readonly','sale_price','brand','pr_code','items'));
            return view('admin.product.create',compact('page_heading','mode','category_list','sub_category_list','category_ids','id','active','name','description','image_path','specs','sellers','seller_user_id','docs','sku','meta_title','meta_keyword','meta_description','product_type','combinations','product','action','attribute_list','selected_attributes','product_variations','attribute_value_ids','attribute_values','regular_price','readonly','sale_price','brand','pr_code','items'));
        }else{
            abort(404);
        }
    }
    public function delete_document($id = '')
    {
        ProductDocsModel::where('id', $id)->delete();
        $status = "1";
        $message = "Document removed successfully";
        echo json_encode(['status' => $status, 'message' => $message]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $status  = "0";
        $message = "";
        $o_data  = [];
        $prev_data = ProductModel::find($id)->toArray();
        $category = ProductModel::find($id);
        if($category){
            $category->deleted = 1;
            $category->active  = 0;
            $category->updated_on = gmdate('Y-m-d H:i:s');
            $category->updated_by = session("user_id");
            $category->save();
            $status = "1";
            $message = "Record has been removed successfully";

            //tracking section
            $track_ins = [
                'old_value'         =>  serialize($prev_data),
                'new_value'         =>   '',
                'section_uid'       =>  'category',
                'section'           =>  'Category',
                'action_type'       =>   'delete',
                'description'       =>   'Category Deleted',
                'created_at'        =>   gmdate('Y-m-d H:i:s'),
                'created_uid'       =>   session("user_id")
            ];
           
        }else{
            $message = "Sorry!.. You cant do this?";
        }

        echo json_encode(['status'=>$status,'message'=>$message,'o_data'=>$o_data]);
    }
    function change_status(Request $request){
        $status  = "0";
        $message = "";
        if(ProductModel::where('id',$request->id)->update(['product_status'=>$request->status])){
            $status = "1";
            $msg = "Successfully activated";
            if(!$request->status){
                $msg = "Successfully deactivated";
            }
            $message = $msg;
        }else{
            $message = "Something went wrong";
        }
        echo json_encode(['status'=>$status,'message'=>$message]);
    }
    function sellers_by_categories(Request $request){
        $cat = $request->cat;
        $sellers = [];
        if($cat){
            $sellers = ProductModel::sellers_by_categories($cat)->get();
        }
        echo json_encode(['status'=>"1",'data'=>$sellers]);
    }

    public function products_requests()
    {
        $page_heading = "Product Requests";
        $filter = ['oodle_product_request.status'=>0];
        $params = [];
        $category_ids = [];
        $params['search_key'] = $_GET['search_key'] ?? '';
        $from = isset($_GET['from']) ? $_GET['from'] : '';
        $to = isset($_GET['to']) ? $_GET['to'] : '';
        $params['from'] = $from;
        $params['to'] = $to;
        $category = isset($_GET['category']) ? $_GET['category'] : '';
        $params['category'] = $category;
        if($category){
            $category_ids[0] = $category;
        }
        
        $search_key = $params['search_key'];
        $list = ProductModel::get_product_request_list($filter, $params)->paginate(10);

        $parent_categories_list = $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0])->get()->toArray();
        $parent_categories_list = Categories::where(['deleted'=>0,'active'=>1])->where('parent_id','!=',0)->get()->toArray();

        // Build category list with Arabic names in parentheses
        $category_list = [];
        foreach ($parent_categories as $cat) {
            $displayName = $cat['name'];
            if (!empty($cat['name_ar'])) {
                $displayName .= ' (' . $cat['name_ar'] . ')';
            }
            $category_list[$cat['id']] = $displayName;
        }
        asort($category_list);

        $sub_categories = [];
        foreach ($parent_categories_list as $row) {
            $sub_categories[$row['parent_id']][$row['id']] = $row['name'];
        }
        $sub_category_list = $sub_categories;


        return view("admin.product.request_list", compact("page_heading", "list","search_key",'category_list','sub_category_list','from','to','category_ids','category'));

    }
    public function add_to_product($id)
    {
        //
        $product = DB::table('oodle_product_request')->find($id);
        if($product){
            $docs = DB::table('oodle_product_request_docs')->where('product_id',$id)->get();
            // dd($docs);
            $page_heading = "Add To Product";
            $mode         = "Edit";
            $category_ids = [];
            $active       = 0;
            $name         = $product->name;
            $description  = $product->description;
            $image_path   = $product->image_path;
            $seller_user_id = $product->seller_user_id;
            $sellers = Users::select('res_users.id', 'display_name','business_name')->where('id',$product->seller_user_id)
            ->get();

            $product_categories = ProductModel::get_product_categories($id,'request');
            $category_ids       = array_column($product_categories,'category_id');

            $specs              = ProductModel::get_product_specs($id,'request');


            $parent_categories_list = $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0])->get()->toArray();
            $parent_categories_list = Categories::where(['deleted'=>0,'active'=>1])->where('parent_id','!=',0)->get()->toArray();

            $parent_categories = array_column($parent_categories, 'name', 'id');
            asort($parent_categories);
            $category_list = $parent_categories;

            $sub_categories = [];
            foreach ($parent_categories_list as $row) {
                $sub_categories[$row['parent_id']][$row['id']] = $row['name'];
            }
            $sub_category_list = $sub_categories;
            return view('admin.product.add_to_product',compact('page_heading','mode','category_list','sub_category_list','category_ids','id','active','name','description','image_path','specs','sellers','seller_user_id','docs'));
        }else{
            abort(404);
        }
    }
    public function delete_prd_req_doc($id = '')
    {
        DB::table('oodle_product_request_docs')->where('id', $id)->delete();
        $status = "1";
        $message = "Document removed successfully";
        echo json_encode(['status' => $status, 'message' => $message]);
    }
    public function req_to_prd(Request $request)
    {
        $status  = "0";
        $message = "";
        $o_data  = [];
        $errors  = [];
        $redirectUrl = '';
        $id      = $request->id;

        $rules   = [
            'seller_id'      => 'required',
            'product_name'      => 'required',
            'category_ids'    => 'required',
            'description'       => 'required'
        ];

        if($id==''){
            // $rules['product_image'] = 'required';
        }

        $validator = Validator::make($request->all(),$rules,
        [
            'seller_id.required' => 'Seller required',
            'category_ids.required' => 'Category required',
            'product_image.image' => 'should be in image format (.jpg,.jpeg,.png)'
        ]);
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        }else{
            $input = $request->all();

            $specs = $request->spec;

            $category_ids=$request->category_ids;

            

            $ins   = [
                'name'          => $request->product_name,
                'updated_on'    => gmdate('Y-m-d H:i:s'),
                'updated_by'    => session("user_id"),
                'seller_user_id'=> $request->seller_id,
                'active'        => $request->active,
                'description'   => $request->description
            ];
            
            if($file = $request->file("product_image")){
                if(isset($request->cropped_upload_image) && $request->cropped_upload_image){
                    $image_parts = explode(";base64,", $request->cropped_upload_image);
                    $image_type_aux = explode("image/", $image_parts[0]);
                    $image_type = $image_type_aux[1];
                    $image_base64 = base64_decode($image_parts[1]);
                    $imageName = uniqid() .time(). '.'.$image_type;
                    $path = \Storage::disk('s3')->put(config('global.product_image_upload_dir').$imageName, $image_base64);
                    $path = \Storage::disk('s3')->url($path);
                    // $file->storeAs(config('global.product_image_upload_dir').$imageName,$image_base64,'s3');
                    $ins['image_path'] = $imageName;
                }else{
                    $dir = config('global.upload_path')."/".config('global.product_image_upload_dir');
                    $file_name = time().$file->getClientOriginalName();
                    //$file->move($dir,$file_name);
                    $file->storeAs(config('global.product_image_upload_dir'),$file_name,'s3');
                    $ins['image_path'] = $file_name;
                }
            }else{
                $ins['image_path'] = $request->image_path; 
            }

            $req_spec_doc_ins = DB::table('oodle_product_request_docs')->select('title','doc_path')->where('product_id',$request->req_id)->get();
            $req_spec_doc_ins = json_decode(json_encode($req_spec_doc_ins), true);
            $button_counter = $request->button_counter;
            
            $spec_doc_ins = [];

            for ($i = 1; $i <= $button_counter; $i++) {
                if ($file = $request->file("spec_doc_image_" . $i)) {
                    $dir = config('global.upload_path') . "/" . config('global.product_image_upload_dir');

                    $file_name = time() . $file->getClientOriginalName();
                    // $file->move($dir, $file_name);
                    $file->storeAs(config('global.product_image_upload_dir'),$file_name,'s3');
                    $spec_doc_ins[] = ['title' => $request->{"spec_doc_title_$i"}, 'doc_path' => $file_name];
                }
            }
            $spec_doc_ins = array_merge($req_spec_doc_ins,$spec_doc_ins);
          
                $ins['created_on'] = gmdate('Y-m-d H:i:s');
                $ins['created_by'] = session("user_id");
                $ret = ProductModel::save_product($ins,$category_ids,$specs,$spec_doc_ins);
                if($ret){
                    DB::table('oodle_product_request')->where('id',$request->req_id)->update(['status'=>1]);
                    $status = "1";
                    $message= "Request successfully added to product";
                }else{
                    $message = "Something went wrong please try again";
                }
            
            
        }
        echo json_encode(['status'=>$status,'message'=>$message,'errors'=>$errors]);
    }

    public function loadProductAttribute(Request $request)
    {
        
            $product_type = $request->product_type;
            if($request->action == 'Create' )
            $action       = 'add';
        else
            $action = 'edit';

            if ( $product_type == 2 ) {
                $attributes = ProductModel::getProductAttributes();
                $attribute_list = [];  //print_r($attributes);
                foreach ($attributes as $row) {
                    $row = (object)$row ;
                    if ( !isset($attribute_list[$row->attribute_id]['name']) ) {
                        $attribute_list[$row->attribute_id]['name'] = $row->attribute_name;
                    }
                    $attribute_list[$row->attribute_id]['values'][] = [$row->attribute_values_id, $row->attribute_values];
                }  
                  $html = view('admin.product.category_attribute_ajax_list',compact('attribute_list', 'action'))->render();

               
            } else {
                 $html = '';
            }
            echo json_encode(['html'=>$html]);
            
        
    }

    public function loadProductVariations(Request $request)
    {
        
            $activity_id = $request->activity_id ?? '';            
            $attributes = $request->product_attribute;            
            $attribute_value_ids = [];
            foreach ($attributes as $attr_id => $attr_values) {                
                foreach ($attr_values as $attr_val_id) {
                    $attribute_value_ids[] = $attr_val_id;
                }
            }

            $attribute_values = [];
            if ( count($attribute_value_ids) > 0 ) {
                $result = ProductModel::getAttributeValuesByIds($attribute_value_ids); 
                foreach ($result as $row) {
                    $attribute_values[$row->attribute_values_id] = $row;
                }
            }  
            $combinations = array_combination(array_values($attributes));
            //echo view('admin/product/product_variant_form', compact('combinations', 'attribute_values'));
            echo json_encode([
                'total_variants' => count($combinations),                
                'html' =>  view('admin/product/product_variant_form', compact('combinations', 'attribute_values','activity_id'))->render()
            ]);
            //$this->render('json');
        
    }

     public function linkNewAttrForProduct(Request $request)
    {
       
        $status = 1;
        $message = '';
        $id = $request->product_id;
        $attr_val_id = $request->attr_val_id;
        $product_attributes = $request->product_attribute;
        $start_index = $request->start_index;
        if ( !empty($id) && !empty($attr_val_id) ) {
            $product = ProductModel::find($id);
            if (! empty(($product)) ) {
                $status = 1;
                $attribute_values = [];
                if (! empty($product_attributes) ) {
                    $attribute_values = array_values($product_attributes);
                }
                $attribute_values[] = [$attr_val_id];
                $combinations = array_combination($attribute_values);

                $attribute_value_ids = [];
                foreach ($attribute_values as $k) {
                    foreach ($k as $v) {
                        $attribute_value_ids[] = $v;
                    }
                }
                $attribute_value_ids[] = $attr_val_id;

                $attribute_values = [];
                if ( count($attribute_value_ids) > 0 ) {
                    $result = ProductModel::getAttributeValuesByIds($attribute_value_ids);
                    foreach ($result as $row) {
                        $attribute_values[$row->attribute_values_id] = $row;
                    }
                }
                $include_wrapper = FALSE;
                if (! $start_index ) {
                    $start_index = 0;
                }

                echo json_encode([
                    'total_variants' => count($combinations) + $start_index,
                    'status' =>  $status,
                    'html' => view('admin/product/product_variant_form', compact('combinations', 'attribute_values', 'include_wrapper', 'start_index'))->render()
                ]);
            }
        }

       
        
    }


      public function unlinkAttrFromProduct(Request $request)
    {
        if ( 1) {
            $status = 1;
            $message = '';
            $id = $request->product_id;
            $attr_val_id = $request->attr_val_id;

            if ( !empty($attr_val_id) && !empty($id) ) {
                $product = ProductModel::find($id);
                if (! empty($product) ) {
                    //$order_count = $this->M_product->productAttrHasOrders($id, $attr_val_id);
                    $order_count = 0;
                    if ( $order_count > 0 ) {
                        $status = 0;
                        $message = 'Oops! it seems like there are orders placed for variants.';
                    } else { 
                        $status = ProductModel::removeVariationAttribute($id, $attr_val_id);
                    }
                }
            }

            echo json_encode(compact('status', 'message'));
            
        }
    }

    public function removeProductImage(Request $request)
    {
        \Log::info('========== REMOVE GALLERY IMAGE REQUEST ==========');
        \Log::info('Request Data: ', $request->all());
    
        $status = 0;
        $message = "";
        $product_id = (int)$request->product_id;
        $image = (string)$request->image;
    
        \Log::info('Product ID: ' . $product_id);
        \Log::info('Image: ' . $image);
    
        if ($product_id && $image) {
            $product = ProductModel::find($product_id);
    
            if ($product) {
                \Log::info('Current gallery images: ' . $product->gallery_images);
    
                if ($product->gallery_images) {
                    $gallery_images = explode(',', $product->gallery_images);
                    \Log::info('Gallery images array before filter: ', $gallery_images);
    
                    $gallery_images = array_filter($gallery_images, function($img) use ($image) {
                        return trim($img) != trim($image);
                    });
    
                    \Log::info('Gallery images array after filter: ', $gallery_images);
    
                    $product->gallery_images = !empty($gallery_images) ? implode(',', $gallery_images) : null;
                    $product->save();
    
                    \Log::info('Gallery images after save: ' . $product->gallery_images);
    
                    // Delete file from storage
                    $file_path = public_path(config('global.product_image_upload_dir') . $image);
                    \Log::info('Attempting to delete file: ' . $file_path);
    
                    if (file_exists($file_path)) {
                        @unlink($file_path);
                        \Log::info('File deleted successfully');
                    } else {
                        \Log::info('File not found');
                    }
    
                    $status = 1;
                    $message = "Gallery image removed successfully";
                } else {
                    \Log::info('No gallery images found in product');
                    $message = "No gallery images found";
                }
            } else {
                $message = "Product not found";
            }
        } else {
            $message = "Invalid request";
        }
    
        return response()->json([
            'status' => $status,
            'message' => $message
        ]);
    }

    public function featuredproducts()
    {
        $page_heading = "Featured Products";

        $list = FeaturedProducts::select('featured_products.*','product_master.name')
        ->join('product_master','product_master.id','=','featured_products.master_product')
        ->paginate(10);
        foreach ($list as $key => $value) {
            $list[$key]->image = "";
        }


        return view("admin.featured_product.list", compact("page_heading", "list"));

    }

    public function featuredcreate()
    {
        $page_heading = "Create Featured Products";
        $id = "";
        $products = ProductMasterModel::get();
        return view("admin.featured_product.create", compact("page_heading","id",'products'));

    }

    public function featuredstore(Request $request)
    {
        $status = "0";
        $message = "";
        $errors = [];
        $rules =[
            'product_master' => 'required',
            'description' => 'required'
        ];

        $validator = Validator::make($request->all(),
        $rules,
            [

                'product_master.required' => 'Product required',
                'description.required' => 'Description required'
            ]
        );
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $ins = [
                'master_product' => $request->product_master,
                'description'    => $request->description
            ];


            $banners = $request->file("banners");

            $banner_images = [];
            if ($banners) {
                foreach ($banners as $ikey => $img) {
                    $response = file_save($img, 'store');
                    if ($response['status']) {
                        $imageName = $response['link'];
                        $banner_images[$ikey] = $imageName;
                    }
                }
            }
            if ($request->id != "") {
                $ins['updated_at'] = gmdate('Y-m-d H:i:s');
                $store = FeaturedProducts::find($request->id);
                $store->update($ins);
                // StoreImages::where('store_id', $request->id)->delete();
                foreach ($banner_images as $bimg) {
                    $b['image'] = $bimg;
                    $b['featured_product_id'] = $request->id;
                    FeaturedProductsImg::insert($b);
                }
                $status = "1";
                $message = "Fatured product updated succesfully";
            } else {
                $check = FeaturedProducts::where('master_product',$request->product_master)->get()->count();
                if($check == 0)
                {


                $ins['created_at'] = gmdate('Y-m-d H:i:s');
                $str_id = FeaturedProducts::create($ins)->id;
                foreach ($banner_images as $bimg) {
                    $b['image'] = $bimg;
                    $b['featured_product_id'] = $str_id;
                    FeaturedProductsImg::insert($b);
                }
                $status = "1";
                $message = "Fatured product added successfully";
                }
                else
                {
                  $status = "1";
                  $message = "Already added";

                }

            }

        }
        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);
    }

    public function editfeatured($id)
    {
        //
        $datamain = FeaturedProducts::find($id);
        if ($datamain) {
            $page_heading = "Featured ";
            $mode = "edit";

            $products = ProductMasterModel::get();
            $images   = FeaturedProductsImg::where('featured_product_id',$id)->get();

            return view("admin.featured_product.create", compact('page_heading', 'mode', 'id','datamain','products','images'));
        } else {
            abort(404);
        }
    }

    public function featuredproducts_old()
    {
        $page_heading = "Featured Products";
        $filter = ['product.deleted'=>0];
        $params = [];
        $category_ids = [];
        $params['search_key'] = $_GET['search_key'] ?? '';
        $from = isset($_GET['from']) ? $_GET['from'] : '';
        $to = isset($_GET['to']) ? $_GET['to'] : '';
        $store = isset($_GET['store']) ? $_GET['store'] : '';
        $vendor = isset($_GET['vendor']) ? $_GET['vendor'] : '';
        $params['from'] = $from;
        $params['to'] = $to;
        $params['store'] = $store;
        $params['vendor'] = $vendor;
        $category = isset($_GET['category']) ? $_GET['category'] : '';
        $params['category'] = $category;
        if($category){
            $category_ids[0] = $category;
        }

        $search_key = $params['search_key'];
        $params['featured']   = 1;

        $sortby = "product.id";
        $sort_order = "desc";
        if(isset($_GET['sort_type']) && $_GET['sort_type'] !="") {
            if($_GET['sort_type'] ==1) {
                $sortby = "product.product_name";
                $sort_order = "asc";
            } else if($_GET['sort_type'] ==2) {
                $sortby = "product.product_name";
                $sort_order = "desc";
            } else if($_GET['sort_type'] ==3) {
                $sortby = "product.id";
                $sort_order = "asc";
            } else if($_GET['sort_type'] ==4) {
                $sortby = "product.id";
                $sort_order = "desc";
            } else if($_GET['sort_type'] ==5) {
                $sortby = "product.updated_at";
                $sort_order = "asc";
            } else if($_GET['sort_type'] ==6) {
                $sortby = "product.updated_at";
                $sort_order = "desc";
            }
        }
        $list = ProductModel::get_products_list($filter, $params,$sortby,$sort_order)->paginate(10);

        $parent_categories_list = $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0])->get()->toArray();
        $parent_categories_list = Categories::where(['deleted'=>0,'active'=>1])->where('parent_id','!=',0)->get()->toArray();

        // Build category list with Arabic names in parentheses
        $category_list = [];
        foreach ($parent_categories as $cat) {
            $displayName = $cat['name'];
            if (!empty($cat['name_ar'])) {
                $displayName .= ' (' . $cat['name_ar'] . ')';
            }
            $category_list[$cat['id']] = $displayName;
        }
        asort($category_list);

        $sub_categories = [];
        foreach ($parent_categories_list as $row) {
            $sub_categories[$row['parent_id']][$row['id']] = $row['name'];
        }
        $sub_category_list = $sub_categories;

        //for search
        $params['featured']   = 0;
        $products   = ProductModel::get_products_list($filter, $params, $sortby, $sort_order)->paginate(1000);
        //for search


        return view("admin.product.featured_list", compact("page_heading", "list","search_key",'category_list','sub_category_list','from','to','category_ids','products'));

    }

    public function savefeatured(Request $request)
    {

        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $redirectUrl = '';

        $validator = Validator::make($request->all(), [
            'txt_products'    => 'required',
        ]);
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $products = $request->txt_products;
            foreach($products as $id)
            {
                $productmodel = ProductModel::find($id);
                $productmodel->featured = 1;
                $productmodel->save();
            }
            $status = "1";
            $message = "Product added to featured successfully";

        }
        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);
    }

    public function deletefeatured($id = '')
    {
        $status = 0;
        FeaturedProducts::where('id', $id)->delete();
        $status = "1";
        $message = "Product successfully removed from featured!";


        echo json_encode(['status' => $status, 'message' => $message]);
    }

    public function delete_ftimage($id = '')
    {
        $status = 0;
        FeaturedProductsImg::where('id', $id)->delete();
        $status = "1";
        $message = "Successfully removed!";


        echo json_encode(['status' => $status, 'message' => $message]);
    }



}
