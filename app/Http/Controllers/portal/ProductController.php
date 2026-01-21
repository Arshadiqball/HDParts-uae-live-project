<?php

namespace App\Http\Controllers\portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductModel;
use App\Models\Categories;
use App\Models\VendorModel;
use App\Models\ProductMasterModel;
use App\Models\Stores;
use App\CustomRequestModel;
use App\RequestModel;
use App\Models\ProductDocsModel;
use App\Models\Brands;
use Validator;
use DB;
use App\Models\ProductAttribute;
use App\Models\Common;
use App\Traits\StoreImageTrait;
use App\Models\Productfeatures;
use Auth;
use App\Models\Cuisine;
use App\Models\ProductCuisines;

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
        if(Auth::user()->role != 3)
        {
            return redirect('portal');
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

        $filter = ['product.deleted'=>0, 'users.id' => auth()->user()->id];
        $params = [];
        $category_ids = [];
        $sr_key=$_GET['search_key'] ?? '';
        $sr_key = str_replace("'","",$sr_key);
        $params['search_key'] = $sr_key;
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

        $parent_categories_list = $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0]);
        $parent_categories_list->where('activity_id',auth()->user()->activity_id);
        $parent_categories_list =  $parent_categories =  $parent_categories_list->get()->toArray();



        $parent_categories = array_column($parent_categories, 'name', 'id');
        asort($parent_categories);
        $category_list = $parent_categories;

        $sub_categories = [];
        foreach ($parent_categories_list as $row) {
            $sub_categories[$row['parent_id']][$row['id']] = $row['name'];
        }
        $sub_category_list = $sub_categories;


        return view("portal.product.list", compact("page_heading", "list","search_key",'category_list','sub_category_list','from','to','category_ids','category','p_name','is_food'));

    }
    public function delete_product($id = '')
    {
        $check = Common::check_already('order_products',['product_id'=>$id,'product_type'=>'1']);
        $status = 0;
        if($check != 1)
        {
            ProductModel::where('id', $id)->update(['deleted' => 1]);
            $status = "1";
            $message = "Record removed successfully";
        }
        else
        {
            $message = "Unable to delete child details exist";
        }

        echo json_encode(['status' => $status, 'message' => $message]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id = "")
    { 
        
        $brand   = Brands::where(['brand.deleted' => 0])->where('activity_id',auth()->user()->activity_id)->get();
        //$product_master = ProductMasterModel::where(['deleted'=>0,'active'=>1])->get();
        //
        // $page_heading = "Create Products";


        $p_name  = 'Create Product';
        $is_food  = '';
        $page_heading  = 'Create Products';
        if(auth()->user()->activity_id == '5'){
            $p_name  = 'Create Dish';
            $page_heading  = 'Create Dishes';
            $is_food  = '1';

        }

        $mode         = "Create";
        $category_ids = [];
        $action = "add"; 
        $active       = '';
        $specs        = [];
        $name         = '';
        $master_product = '';
        $seller_user_id         = '';
        $store_id               = '';
        $description  = '';
        $image_path   = '';
        $docs=[];
        $sku = "";
        $meta_title = "";
        $meta_keyword = "";
        $meta_description = "";
        $product_type = 1;
        $attribute_list = ProductModel::getProductAttributes();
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
        $shipment_and_policies='';
         $prod_features=[];
        $prod_features_ids=[];
        $sellers = VendorModel::select('users.id', 'vendor_details.company_name as name')->where(['role'=>'3','users.verified'=>'1','users.deleted'=>'0','users.deleted'=>'0'])
        ->leftjoin('vendor_details','vendor_details.user_id','=','users.id')
        ->get();
        //$sellers = [];

        // $parent_categories_list = $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0])->get()->toArray();

        $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0]);
        $parent_categories_list =  $parent_categories = $parent_categories->get()->toArray();


        $parent_categories_list = Categories::where(['deleted'=>0,'active'=>1])->where('parent_id','!=',0)->get()->toArray();

        $parent_categories = array_column($parent_categories, 'name', 'id');
        asort($parent_categories);
        $category_list = $parent_categories;
        

        $sub_categories = [];
        foreach ($parent_categories_list as $row) {
            $sub_categories[$row['parent_id']][$row['id']] = $row['name'];
        }
        $sub_category_list = $sub_categories;
        $combinations = [];
        $selected_attributes = [];
        $product_variations = [];
        $attribute_value_ids = [];
        $attribute_values = [];
        $stores           = [];
        $product          = [];
        $product_desc_full = "";
        $bar_code = "";
        $product_code = "";
        

        $Cuisines = Cuisine::where(['deleted' => '0','status' => '1'])->orderBy('sort_order', 'asc')->get();
        $Cuisines_ids = [];
        
        $moda_sub_categories = [];
        if($id !="" && $id >0 ) { 
            $product = ProductModel::getProductInfo($id); //print_r($product); die();
            
            $prod_features=Productfeatures::where('product_id',$id)->get();
            $prod_features_ids=Productfeatures::where('product_id',$id)->pluck('product_feature_id')->toArray();
            $action = "edit";
            if($product){
                $product = $product[0];
                $docs = ProductDocsModel::where('product_id',$id)->get()->toArray();
                $page_heading = "Edit Product";

                $p_name  = 'Edit Product';
                $page_heading  = 'Edit Product';
                if(auth()->user()->activity_id == '5'){
                    $p_name  = 'Edit Dish';
                    $page_heading  = 'Edit Dish';
                }


                $mode         = "edit";
                $category_ids = [];
                //$master_product = $product->master_product;
                $readonly = ($product->product_status == 1 ) ? TRUE : FALSE;
                $product_type = $product->product_type;
                $sku = $product->product_unique_iden;
                $meta_title     = $product->meta_title;
                $meta_keyword   = $product->meta_keyword;
                $meta_description = $product->meta_description;
                $active       = $product->product_status;
                $name         = $product->product_name;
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
                $product_desc_full = $product->product_full_descr;
                $bar_code = $product->barcode;
                $product_code = $product->pr_code;
                
                $default_category_id = $product->default_category_id;
                $default_attribute_id = $product->default_attribute_id;
                $product_categories = ProductModel::get_product_categories($id);
                $category_ids       = array_column($product_categories,'category_id');
                $specs              = ProductModel::get_product_specs($id);
                $attribute_value_ids = [];  
                $product_variant_attributes = ProductModel::getProductVariationAttributes($id);
                $stores       = Stores::select('id','store_name')->where(['deleted' => 0,'active'=>1,'vendor_id'=>$seller_user_id])->get();
                $Cuisines = Cuisine::where(['deleted' => '0','status' => '1'])->orderBy('sort_order', 'asc')->get();
                $Cuisines_ids = ProductCuisines::where('product_id',$id)->pluck('cuisine_id')->toArray();
                 $shipment_and_policies = $product->shipment_and_policies;
                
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


            
            
            }
        }
    
        $all_features=\App\Models\ProductFeature::get();
        return view('portal.product.create',compact('all_features','page_heading','prod_features','shipment_and_policies','mode','category_list','sub_category_list','category_ids','id','active','name','description','image_path','specs','sellers','seller_user_id','docs','sku','meta_title','meta_keyword','meta_description','product_type','combinations','product','action','attribute_list','size_chart','selected_attributes','product_variations','attribute_value_ids','attribute_values','regular_price','readonly','sale_price','stock_quantity','input_index','t_variant_allow_backorder','taxable','product_desc','product_desc_full','bar_code','product_code','default_category_id','default_attribute_id','brand','pr_code','store_id','stores','p_name','is_food','Cuisines','Cuisines_ids'));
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
        $rules   = [
           // 'seller_id'      => 'required',
            'product_name'      => 'required',
            'category_ids'    => 'required',
            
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
            'category_ids.required' => 'Category required',
            'product_image.image' => 'should be in image format (.jpg,.jpeg,.png)',
            'product_video.max' => 'Video must not exceed 50MB',
            'product_video.mimes' => 'Only MP4, WebM, MOV formats are allowed',

        ]);
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        }else{
            $input = $request->all();

            $specs = $request->spec;

            $category_ids=$request->category_ids;

            if($id) {
                $productDetails = ProductModel::getProductInfo($id);
                $productDetails = $productDetails[0];
                $action ="edit";
                $product_type = $productDetails->product_type;
                $videoPath =$productDetails->video;
                
            } else {
                $action = "add";
                $product_type = $request->product_type;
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
                // Delete the old video file if it exists
                if (!empty($productDetails->video)) {
                    
                    $productDetails->video = "";
                    
                }
            }
          



            $ins   = [
                'name'          => $request->product_name,//ProductMasterModel::find($request->product_name)->name,
                'updated_on'    => gmdate('Y-m-d H:i:s'),
                'updated_by'    => session("user_id"),
                'seller_user_id'=> Auth::user()->id,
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
            
            $categories = $request->category_ids; 
          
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

           
           
            $vendor_id = Auth::user()->id;
            $activity_id = VendorModel::find($vendor_id)->activity_id ?? '';
            $data = [
                'product' => [
                    'product_type' => $product_type??0,
                    'product_name' => $request->product_name,//ProductMasterModel::find($request->product_name)->name,
                    'video'         => $videoPath,
                    'thumbnail'         => $thumbnailPath,
                    'product_name_arabic' => $request->product_name_arabic,
                    'product_desc_full' => $request->product_desc ,
                    'product_desc_full_arabic' => $request->product_desc_full_arabic,
                    'product_desc_short' => $request->product_desc,
                    'product_desc_short_arabic' => $request->product_desc_arabic,
                    'product_vender_id' => $vendor_id??0,
                    'meta_title' => $request->meta_title??0,
                    'meta_keyword' => $request->meta_keyword??0,
                    'meta_description'    => $request->meta_description??0,
                    'default_category_id' => $request->default_category_id??0,
                    'product_brand_id'    => $request->brand??0,
                    'featured'            => $request->featured ?? 0,
                    'recommended'         => $request->recommended ?? 0,
                    // 'master_product'      => $request->product_name ?? 0,
                    'boxcount'            => $request->boxcount?? "0",
                    'activity_id'=>1,
                    'shipment_and_policies'=>$request->shipment_and_policies,
                    'new_arrival'=>$request->new_arrival??0,
                    'trending'=>$request->trending??0,
                    'home_decor'=>$request->home_decor,
                    'fashion'=>$request->fashion,
                    'extra_info'=>$request->extra_info,
                    'extra_info_title'=>$request->extra_info_title
                ],
                'product_category' => $categories,
                'features'=>$request->feature_ids,
                'specifications' => $request->spec,
                'items' => $request->item,
                'items' => $request->item,
                'cuisines' => $request->cuisines,
            ];
            if($product_type!=1) {

              //  $data['product']['default_attribute_id'] = $request->default_attribute_selected;
            }

            if ( !$id) {
                $action_date =  date('Y-m-d H:i:s');
                $data['product']['product_vender_id'] = $vendor_id;
                $data['product']['product_created_by'] = $vendor_id;
                $data['product']['created_at'] = $action_date;
                $data['product']['product_unique_iden'] = -1;
                $data['product']['product_status'] = 0;
                $data['product']['product_vendor_status'] = 0;
                $data['product']['product_deleted'] = 0;
                $data['product']['product_variation_type'] = 1;
                $data['product']['product_taxable'] = 1;
            } else  {

                unset($data['product']['product_type']);
                $data['product']['product_updated_by'] = $vendor_id;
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
                
                
                if(isset($imageFiles['simple'])) {
                    $data['product']['product_image'] = trim(implode(',', $imageFiles['simple']), ',');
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
                    $variant_attribute_id = $request->product_variant_attribute_id;
                    $variant_regular_price =  $request->product_variant_regular_price ;
                    $variant_sale_price =  $request->product_variant_sale_price;
                    $variant_stock_quantity =  $request->product_variant_stock_qty;
                    $variant_allow_backorder =   $request->product_variant_allow_backorder;
                    $variant_taxable =   $request->taxable;
                    $variant_attribute_values =  $request->product_variant_attribute_values ;
                    $variant_short_desc =  $request->product_variant_short_desc;
                    $variant_full_desc =  $request->product_variant_full_desc;
                    $variant_barcode =  $request->product_variant_barcode;
                    $variant_product_code =  $request->product_variant_product_code;
                    $variant_weight    =  $request->weight_variant;
                    $variant_length    =  $request->length_variant;
                    $variant_width     =  $request->width_variant;
                    $variant_height    =  $request->height_variant;
                    $default_attribute =  $request->default_attribute_id;
                    $variant_size_chart=  $request->size_chart_attr;
                    $variant_size_chart_old=  $request->size_chart_attr_old;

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
                           $size_chart_attr_file = $variant_size_chart_old[$vi];
                           if(!empty($variant_size_chart[$vi]))
                           {
                             $destinationPath = 'uploads/products/';
                             $size_chart_attr = time().$variant_size_chart[$vi]->getClientOriginalName();
                             $variant_size_chart[$vi]->move($destinationPath, $size_chart_attr);
                             $size_chart_attr_file = $destinationPath.$size_chart_attr;
                           }
                           
                            //size chart image END

                            $t_attribute = [
                                'regular_price' => $variant_regular_price[$vi] ?? 0,
                                'sale_price' => $variant_sale_price[$vi] ?? 0,
                                'stock_quantity' => $variant_stock_quantity[$vi] ?? 0,
                                'allow_back_order' => $variant_allow_backorder[$vi] ?? 0,
                                'taxable' => $variant_taxable[$vi] ?? 0,
                                'image' => implode( ',', ($imagesList[$vi] ?? []) ),
                                'attribute_values' => $variant_attribute_values[$vi] ?? [],
                                 'product_desc' => $variant_short_desc[$vi] ?? '',
                                 'product_full_descr' => $variant_full_desc[$vi] ??'',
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
            // dd($default_attribute,$data['product_multi_variant']);
            if($id){ 
                
                $ret = 1;    
                $data['product']['updated_at'] = date('Y-m-d H:i:s');
               
                $ret = ProductModel::update_product($id,$data['product'],$data['product_category'],$data['items'],$data['specifications'],$spec_doc_ins,$data);

                if($ret){
                    $status = "1";
                    $message= $p_name_text." updated successfully";
                }else{
                    $message = "Something went wrong please try again";
                }
            } else{
                $ret = ProductModel::addProductByVendor($data);  
                
                if($ret){
                    $status = "1";
                    $message= $p_name_text." saved successfully";
                }else{
                    $message = "Something went wrong please try again";
                }
            }
            
            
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
       
        $productsall = ProductModel::where(['deleted' => 0])->get();
        //
        $combinations = [];
        $product = ProductModel::find($id); 
        $brand   = Brand::where(['brand.deleted' => 0])->get();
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
            $seller_user_id = session("user_id");
            $selected_attributes = [];
            $regular_price =$product->regular_price;
             $items              = ProductModel::get_product_items($id);

            $pr_code = $product->pr_code;
            $sale_price = $product->sale_price;
            $sellers = Users::select('res_users.id', 'display_name','business_name')->join('res_users_groups', 'res_users_groups.user_id', '=', 'res_users.id')
                ->join('res_groups', 'res_groups.id', '=', 'res_users_groups.group_id')
                ->where('res_groups.name', 'seller')
                ->get();
            $product_categories = ProductModel::get_product_categories($id);
            $category_ids       = array_column($product_categories,'category_id');
            $specs              = ProductModel::get_product_specs($id);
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

            return view('portal.product.create',compact('page_heading','items','mode','category_list','sub_category_list','category_ids','id','active','name','description','image_path','specs','sellers','seller_user_id','docs','sku','meta_title','meta_keyword','meta_description','product_type','combinations','product','action','attribute_list','selected_attributes','product_variations','attribute_value_ids','attribute_values','regular_price','readonly','sale_price','brand','pr_code','productsall'));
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
            $message = "Product removed successfully";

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

        $parent_categories = array_column($parent_categories, 'name', 'id');
        asort($parent_categories);
        $category_list = $parent_categories;

        $sub_categories = [];
        foreach ($parent_categories_list as $row) {
            $sub_categories[$row['parent_id']][$row['id']] = $row['name'];
        }
        $sub_category_list = $sub_categories;


        return view("portal.product.request_list", compact("page_heading", "list","search_key",'category_list','sub_category_list','from','to','category_ids','category'));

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
            return view('portal.product.add_to_product',compact('page_heading','mode','category_list','sub_category_list','category_ids','id','active','name','description','image_path','specs','sellers','seller_user_id','docs'));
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
            $html = view('portal.product.category_attribute_ajax_list',compact('attribute_list', 'action'))->render();


        } else {
            $html = '';
        }
        echo json_encode(['html'=>$html]);


    }

    public function loadProductVariations(Request $request)
    {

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
            'html' =>  view('portal/product/product_variant_form', compact('combinations', 'attribute_values'))->render()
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
                    'html' => view('portal/product/product_variant_form', compact('combinations', 'attribute_values', 'include_wrapper', 'start_index'))->render()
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
        $status = 0;
        $message = "";
        $product_id = (int)$request->product_id;
        $variant_id = (int)$request->variant_id;
        $product_type = (int)$request->product_type;
        $image = (string)$request->image;
        if($product_id !="" && $variant_id !=""  && $product_type !="" && $image !="" ) {
            $product = ProductModel::getProductVariants($product_id,$variant_id );
            if(!empty($product)) {
                $product = array_shift($product);
                $imageArr = explode(",",$product->image);
                $arValues  = array_values($imageArr);
                $k = array_search($image, $imageArr);

                unset($imageArr[$k])  ;
                $imageArr = array_unique(array_filter($imageArr));
                $newimage = implode(",",$imageArr);
                ProductAttribute::where('product_id',$product_id)->where('product_attribute_id',$variant_id)->update(['image'=>$newimage]);
                $status = 1;
                $message = "Deleted ";
            }
        }
        echo json_encode(compact('status', 'message'));
    }


}
