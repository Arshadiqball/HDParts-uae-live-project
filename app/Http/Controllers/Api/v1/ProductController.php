<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\ModaSubCategories;
use App\Models\Likes;
use App\Models\ProductModel;
use App\Models\FeaturedProducts;
use App\Models\FeaturedProductsImg;
use App\Models\Stores;
use App\Models\Personalization;
use App\Models\VendorDetailsModel;
use App\Models\User;
use App\Models\Rating;
use App\Models\Categories;
use App\Models\Cuisine;
use App\Models\ProductAttribute;
use App\Models\RecentlyViewedProduct;
use App\Models\VendorModel;
use App\Models\Cart;
use App\Models\Brands;
use App\Models\BrandModel;
use App\Models\ModelOptions;
use App\Models\Productfeatures;
use DB;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private function validateAccesToken($access_token)
    {

        $user = User::where(['user_access_token' => $access_token])->get();

        if ($user->count() == 0) {
            http_response_code(401);
            echo json_encode([
                'status' => (string) 0,
                'message' => login_message(),
                'oData' => [],
                'errors' => (object) [],
            ]);
            exit;
        } else {
            $user = $user->first();
            if ($user->active == 1 || $user->role!=2) {
                return $user->id;
            } else {
                http_response_code(401);
                echo json_encode([
                    'status' => (string) 0,
                    'message' => login_message(),
                    'oData' => [],
                    'errors' => (object) [],
                ]);
                exit;
                return response()->json([
                    'status' => (string) 0,
                    'message' => login_message(),
                    'oData' => [],
                    'errors' => (object) [],
                ], 401);
                exit;
            }
        }
    }
    function product_filters(Request $request)
    {
        $status = (string) 1;
        $message = "";
        $o_data = [];
        $errors = [];
        $validator = Validator::make($request->all(), []);

        if ($validator->fails()) {
            $message = "Validation error occured";
            $errors = $validator->messages();
            return response()->json([
                'status' => (string) 0,
                'message' => $message,
                'errors' => (object) $errors,
            ], 200);
        }

        $access_token = $request->access_token;
        $limit = isset($request->limit) ? $request->limit : 10;
        $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;

        $where['deleted'] = 0;
        $where['product_status'] = 1;

        if($request->vendor_id){
            $where['product_vender_id']   = $request->vendor_id;
        }
        if($request->category_id){
            // $where['category_id'] = $request->category_id;
        }

        $categories = Categories::whereHas('product_categories.product',function($q) use($request){
            $q->when($request->vendor_id,function($qq) use($request){
                $qq->where('product_vender_id',$request->vendor_id);
            });
        })
        ->where(['deleted' => '0','active' => '1'])->orderBy('sort_order', 'asc')->select('id','name','image','banner_image','activity_id');
        if($request->activity_id){
            $categories->where('activity_id',$request->activity_id);
        }
        $categories = $categories->get();


        $Cuisine = Cuisine::whereHas('product_cuisine.product',function($q) use($request){
            $q->when($request->vendor_id,function($qq) use($request){
                $qq->where('product_vender_id',$request->vendor_id);
            });
        })->where(['deleted' => '0','status' => '1'])->orderBy('sort_order', 'asc')->select('id','name');
        $Cuisine = $Cuisine->get();


        $min_products = ProductModel::where($where)->select('product_category.*','product.id', 'product.product_name', 'product.product_type', 'default_attribute_id','master_product','product.featured','product.recommended','product_selected_attribute_list.*')
        ->join("product_selected_attribute_list","product_selected_attribute_list.product_id","=","product.id")
        ->join("product_category","product_category.product_id","=","product.id");
        if($request->category_id){
            $cat_id = explode(',', $request->category_id);
            $min_products->whereIn("product_category.category_id",$cat_id);
            // ->whereIn('product.id',function($query) use ($cat_id){
            //     $query->select('product_id')->from('product_category')->where("category_id","=",$cat_id);
            // });
        }
        if($request->cuisines_ids){
            $cuisine_id = explode(',', $request->cuisines_ids);
            $min_products->whereHas('product_cuisine',function($c_q) use($cuisine_id){
                return $c_q->whereIn("cuisine_id",$cuisine_id);
            });
        }
        $min_price = $min_products->orderBy('sale_price','asc')->first()->sale_price ?? 0;

        $max_products = ProductModel::where($where)->select('product_category.*','product.id', 'product.product_name', 'product.product_type', 'default_attribute_id','master_product','product.featured','product.recommended','product_selected_attribute_list.*')
        ->join("product_selected_attribute_list","product_selected_attribute_list.product_id","=","product.id")
        ->join("product_category","product_category.product_id","=","product.id");

        if($request->category_id){
            $cat_id = explode(',', $request->category_id);
            $max_products->whereIn("product_category.category_id",$cat_id);
            // ->whereIn('product.id',function($query) use ($cat_id){
            //     $query->select('product_id')->from('product_category')->where("category_id","=",$cat_id);
            // });
        }
        if($request->cuisines_ids){
            $cuisine_id = explode(',', $request->cuisines_ids);
            $max_products->whereHas('product_cuisine',function($c_q) use($cuisine_id){
                return $c_q->whereIn("cuisine_id",$cuisine_id);
            });
        }
        $max_price = $max_products->orderBy('sale_price','desc')->first()->sale_price ?? 0;

        $o_data['min_price']    = $min_price;
        $o_data['max_price']    = $max_price;
        $o_data['categories']   = $categories;
        $o_data['Cuisine']      = $Cuisine;


        if(request()->test){
            $ps  = ProductModel::get();
            foreach ($ps as $key => $p) {
                if(Rating::where(['product_id'=>$p->id])->get()->count()){
                    $p_avg = number_format(Rating::avg_rating(['product_id'=>$p->id]), 1, '.', '');
                    if($p){
                        $p->rating_avg = $p_avg;
                        $p->save();
                    }
                }
            }

        }
        
        $o_data = convert_all_elements_to_string($o_data);
        $o_data['categories']   = $categories->count() ? convert_all_elements_to_string($categories) : [];
        $o_data['Cuisine']      = $Cuisine->count() ? convert_all_elements_to_string($Cuisine) : [];
        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => ($o_data)], 200);
    }
    function list(Request $request)
    {
        $status = (string) 1;
        $message = "";
        $o_data = [];
        $errors = [];
        $validator = Validator::make($request->all(), []);

        if ($validator->fails()) {
            $message = "Validation error occured";
            $errors = $validator->messages();
            return response()->json([
                'status' => (string) 0,
                'message' => $message,
                'errors' => (object) $errors,
            ], 200);
        }

        $access_token = $request->access_token;
        $limit = isset($request->limit) ? $request->limit : 10;
        $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;

        $where['deleted'] = 0;
        $where['product_status'] = 1;

        $filter['search_text'] = $request->search_text;
        $filter['vendor_id']   = $request->vendor_id;
        $filter['activity_id'] = $request->activity_id;
        $filter['category_id'] = $request->category_id;
        $filter['category_ids'] = $request->category_ids;
        $filter['start_price'] = $request->start_price;
        $filter['end_price'] = $request->end_price;
        $filter['ratting'] = $request->ratting;
        $filter['cuisines_ids'] = $request->cuisines_ids;
        $price_order=$request->price_order;
        $product_name=$request->product_name;
        $top_rated=$request->top_rated;
       // dd($price_order);
        $list = ProductModel::products_list($where, $filter, $limit, $offset,[],$price_order,$product_name,$top_rated)->get();
       
        $user = User::where('user_access_token', $access_token)->first();
        $products = $this->product_inv($list, $user);
        $o_data['list'] = $products->count() ? convert_all_elements_to_string($products) : [];
        // $o_data = ($o_data);
        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => $o_data], 200);
    }
    
    public function product_inv($products, $user)
    {
        
        foreach ($products as $key => $val) {
            $products[$key]->is_liked = 0;
            $where['product_id'] = $val->id;
            $productDetails = ProductModel::find($val->id);
            $ratings = Rating::where('product_id', $val->id)->get();
            $products[$key]->avg_rating = number_format(number_format($ratings->avg('rating'), 1, '.', ''), 1, '.', '');
            $products[$key]->rating_count = $ratings->count();
            //if(request()->test){
                $products[$key]->ratings_list = $ratings;
            //}
            if ($user) {
                $is_liked = Likes::where(['product_id' => $val->id, 'user_id' => $user->id])->count();
                if ($is_liked) {
                    $products[$key]->is_liked = 1;
                }
            }
            $det = [];
            if ($val->product_type == 2) {
                $det = DB::table('product_selected_attribute_list')->select('product_attribute_id', 'stock_quantity', 'sale_price', 'regular_price', 'image', 'product_full_descr')->where('product_id', $val->id)->first();
                if ($det) {
                    $images = $productDetails->gallery_images;
                    if ($images) {
                        $images = explode(',', $images);
                        $i = 0;
                        $prd_img = [];
                        foreach ($images as $img) {
                            if ($img) {
                                $prd_img[$i] = get_uploaded_image_url($img,'product_image_upload_dir');//url(config('global.upload_path') . '/' . config('global.product_image_upload_dir') . $img);
                                // dd($prd_img[$i],config('global.upload_path') .  config('global.product_image_upload_dir') . $img);
                                $i++;
                            }
                        }
                        $det->image = $prd_img;
                    } else {
                        $det->image = [];
                    }
                    $salePrice = floatval($det->sale_price);
                    $regularPrice = floatval($det->regular_price);
                     //$det->sale_price = $salePrice;
                     if ($salePrice == 0) {
                        $det->sale_price = $regularPrice;
                    } else {
                        $det->sale_price = $salePrice;
                    }
                    $det->regular_price = $regularPrice;
                    $det->discount = ($regularPrice > 0 && $salePrice < $regularPrice) ? round((($regularPrice - $salePrice) / $regularPrice) * 100) : 0;
                }
            } else {
                $det = DB::table('product_selected_attribute_list')->select('product_attribute_id', 'stock_quantity', 'sale_price', 'regular_price', 'image', 'product_full_descr')->where('product_id', $val->id)->orderBy('product_attribute_id', 'DESC')->limit(1)->first();
                  $det = (object)[
                    'product_attribute_id' => "",
                    'stock_quantity' => 0,
                    'sale_price' => 0,
                    'regular_price' => 0,
                    'image' => [],
                    'product_full_descr' => '',
                    'discount' => 0
                ];
               // if ($det) {
                    $images = $productDetails->gallery_images;
                    
                    if ($images) {
                        $images = explode(',', $images);
                        $i = 0;
                        $prd_img = [];

                        foreach ($images as $img) {
                            if ($img) {
                                $prd_img[$i] = get_uploaded_image_url($img,'product_image_upload_dir');//url(config('global.upload_path') . '/' . config('global.product_image_upload_dir') . $img);
                                $i++;
                            }
                        }
                        $det->image = $prd_img;
                    } else {
                        $det->image = [];
                    }
                    $salePrice = floatval($productDetails->product_discounted_price);
                    $regularPrice = floatval($productDetails->product_current_price);
                    
                    //$det->sale_price = $salePrice;
                    if ($salePrice == 0) {
                      
                        $det->sale_price = $regularPrice;
                    } else {
                        $det->sale_price = $salePrice;
                    }
                    
                    
                    $det->regular_price = $regularPrice;
                    $det->discount = ($regularPrice > 0 && $salePrice < $regularPrice) ? round((($regularPrice - $salePrice) / $regularPrice) * 100) : 0;
                //}
            }
            if (!$det) {
             $det = (object)[
                    'product_attribute_id' => "",
                    'stock_quantity' => 0,
                    'sale_price' => 0,
                    'regular_price' => 0,
                    'image' => [],
                    'product_full_descr' => '',
                    'discount' => 0
                ];
            } elseif (!isset($det->discount)) {
                $det->discount = 0;
            }
            $products[$key]->inventory = $det;
        }
        return $products;
    }

    public function product_inv_old($products, $user)
    {
        foreach ($products as $key => $val) {
            $products[$key]->is_liked = 0;
            $where['product_id'] = $val->id;
            $ratings = Rating::where('product_id', $val->id)->get();
            $products[$key]->avg_rating = number_format(number_format($ratings->avg('rating'), 1, '.', ''), 1, '.', '');
            $products[$key]->rating_count = $ratings->count();
            //if(request()->test){
                $products[$key]->ratings_list = $ratings;
            //}
            if ($user) {
                $is_liked = Likes::where(['product_id' => $val->id, 'user_id' => $user->id])->count();
                if ($is_liked) {
                    $products[$key]->is_liked = 1;
                }
            }
            $det = [];
            if ($val->default_attribute_id) {
                $det = DB::table('product_selected_attribute_list')->select('product_attribute_id', 'stock_quantity', 'sale_price', 'regular_price', 'image', 'product_full_descr')->where('product_id', $val->id)->where('product_attribute_id', $val->default_attribute_id)->first();
                if ($det) {
                    $images = $det->image;
                    if ($images) {
                        $images = explode(',', $images);
                        $i = 0;
                        $prd_img = [];
                        foreach ($images as $img) {
                            if ($img) {
                                $prd_img[$i] = get_uploaded_image_url($img,'product_image_upload_dir');//url(config('global.upload_path') . '/' . config('global.product_image_upload_dir') . $img);
                                // dd($prd_img[$i],config('global.upload_path') .  config('global.product_image_upload_dir') . $img);
                                $i++;
                            }
                        }
                        $det->image = $prd_img;
                    } else {
                        $det->image = [];
                    }
                    $salePrice = floatval($det->sale_price);
                    $regularPrice = floatval($det->regular_price);
                    $det->discount = ($regularPrice > 0 && $salePrice < $regularPrice) ? round((($regularPrice - $salePrice) / $regularPrice) * 100) : 0;
                }
            } else {
                $det = DB::table('product_selected_attribute_list')->select('product_attribute_id', 'stock_quantity', 'sale_price', 'regular_price', 'image', 'product_full_descr')->where('product_id', $val->id)->orderBy('product_attribute_id', 'DESC')->limit(1)->first();

                if ($det) {
                    $images = $det->image;
                    if ($images) {
                        $images = explode(',', $images);
                        $i = 0;
                        $prd_img = [];

                        foreach ($images as $img) {
                            if ($img) {
                                $prd_img[$i] = get_uploaded_image_url($img,'product_image_upload_dir');//url(config('global.upload_path') . '/' . config('global.product_image_upload_dir') . $img);
                                $i++;
                            }
                        }
                        $det->image = $prd_img;
                    } else {
                        $det->image = [];
                    }
                    $salePrice = floatval($det->sale_price);
                    $regularPrice = floatval($det->regular_price);
                    $det->discount = ($regularPrice > 0 && $salePrice < $regularPrice) ? round((($regularPrice - $salePrice) / $regularPrice) * 100) : 0;
                }
            }
            if (!$det) {
             $det = (object)[
                    'product_attribute_id' => "",
                    'stock_quantity' => 0,
                    'sale_price' => 0,
                    'regular_price' => 0,
                    'image' => [],
                    'product_full_descr' => '',
                    'discount' => 0
                ];
            } elseif (!isset($det->discount)) {
                $det->discount = 0;
            }
            $products[$key]->inventory = $det;
        }
        return $products;
    }
    public function product_like_dislike(REQUEST $request)
    {
        $status = (string) 0;
        $message = "";
        $o_data = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'product_id' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $user_id = $this->validateAccesToken($request->access_token);
            $product_id = $request->product_id;
            $check_exist = ProductLikes::where(['product_id' => $product_id, 'user_id' => $user_id])->get();
            if ($check_exist->count() > 0) {
                ProductLikes::where(['product_id' => $product_id, 'user_id' => $user_id])->delete();
                $status = (string) 1;
                $message = "disliked";
            } else {
                $like = new ProductLikes();
                $like->product_id = $product_id;
                $like->user_id = $user_id;
                $like->created_at = gmdate('Y-m-d H:i:s');
                $like->save();
                if ($like->id > 0) {
                    $status = (string) 1;
                    $message = "liked";
                } else {
                    $message = "faild to like";
                }
            }
        }
        return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200);
    }

    public function details(Request $request)
    {
        $ar = ["1"=>"1","2"=>"4"];
        //echo json_encode($ar);
        $status = (string) 1;
        $message = "";
        $o_data = [];
        $errors = [];
        $product = [];
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|numeric|min:0|not_in:0',
        ]);

        if ($validator->fails()) {
            $message = "Validation error occured";
            $errors = $validator->messages();
            return response()->json([
                'status' => (string) 0,
                'message' => $message,
                'errors' => (object) $errors,
            ], 200);
        }

        $access_token = $request->access_token;
        $user = User::where('user_access_token', $access_token)->first();
        $product_id = $request->product_id;
        $prod_features=Productfeatures::where('product_id',$product_id)->pluck('product_feature_id')->toArray();
        $all_features=\App\Models\ProductFeature::whereIn('id', $prod_features)->get();
        $tall_features= $all_features;
        if(empty($tall_features->first())){
            $all_features=[];
        }
        $product_variant_id = $request->product_variant_id;

        $sattr = $request->sattr;
        $sattr = json_decode($request->sattr, true);
        $return_status = true;
        if(isset($request->newattr_ids)){
            $attr_ids = explode(",",$request->newattr_ids);
            $attr_values = explode(",",$request->newattr_values);
            //$attr_values = array_reverse($attr_values);
            $ar = array();
            $myObj = new \stdClass();
            foreach($attr_ids as $k=>$id){
                $myObj->$id=$attr_values[$k];
            }
            $sattr=(array)$myObj;
        }

        if (!$product_variant_id) {
            list($return_status, $product_attribute_id, $message) = ProductModel::get_product_attribute_id_from_attributes($sattr, $product_id);
            $product_variant_id = $product_attribute_id;
        }

        if (!$return_status) {
            $status = (string) 0;
            $message = "Invalid data passed";
            return response()->json([
                'status' => "0",
                'message' => $message,
                'errors' => (object) $errors,
            ], 200);
        }

        list($status, $product, $message) = ProductModel::getProductVariant($product_id, $product_variant_id);
        if (!$status || empty($product)) {
            return response()->json([
                'status' => "0",
                'message' => "Product not found",
                'errors' => (object) [],
            ], 200);
        }

       

        if ($status && !empty($product)) {
            $product = process_product_data_api($product,$user);
            
           
             if(empty($user)){
                $user_id = null;
            }else{
                $user_id = $user->id;
            }
            // $personalization = Personalization::where('user_id', $user->id)
            //     ->where('product_id', $product['product_id'])
            //     ->first();
            $cookie_id = $request->cookie('user_cookie_id') ?? Str::uuid()->toString();
            $personalization = "";
        
            $product['personalize_id'] = $personalization ? (string) $personalization->id : "";
            $product['notes'] = $personalization ? (string) $personalization->notes : "";
            $product['uploaded_file_name'] = $personalization ? (string) $personalization->uploaded_file_path : "";
            $product['uploaded_file_url'] = ($personalization && $personalization->uploaded_file_path)
                ? get_uploaded_image_url($personalization->uploaded_file_path, 'product_image_upload_dir')
                : "";
               
            $product['is_liked'] = 0;
            $where['product_id']   = $product['product_id'];
            
            $ratings = Rating::where('product_id', $product['product_id'])->get();
            
            $product['avg_rating'] = number_format(Rating::avg_rating($where), 1, '.', '');

            $where['title']   = 'Quality';
            $product['quality_rating'] = number_format(Rating::avg_rating($where), 1, '.', '');

            $where['title']   = 'Delivery';

            $product['delivery_rating'] = number_format(Rating::avg_rating($where), 1, '.', '');

            $where['title']   = 'Overl All';

            $product['overall_rating'] = number_format(Rating::avg_rating($where), 1, '.', '');

            $product['rating_count'] = $ratings->count();
            if ($user) {
                $is_liked = Likes::where(['product_id' => $product['product_id'], 'user_id' => $user->id])->count();
                if ($is_liked) {
                    $product['is_liked'] = 1;
                }
            }


                     

            // Normalize JSON input
             // Normalize JSON input
            $productBrandsRaw  = is_string($product['product_brand_id'] ?? null)
                ? json_decode($product['product_brand_id'], true)
                : ($product['product_brand_id'] ?? []);
            
            $productModelsRaw  = is_string($product['brand_model_id'] ?? null)
                ? json_decode($product['brand_model_id'], true)
                : ($product['brand_model_id'] ?? []);
            
            $productOptionsRaw = is_string($product['model_option_id'] ?? null)
                ? json_decode($product['model_option_id'], true)
                : ($product['model_option_id'] ?? []);
            
            // Final response arrays
            $product['product_brands']  = [];
            $product['product_models']  = [];
            $product['product_options'] = [];
            $product['product_years']   = [];
            
            // Load brands
            if (!empty($productBrandsRaw)) {
                $brandsData = Brands::whereIn('id', $productBrandsRaw)->get();
                foreach ($brandsData as $b) {
                    $product['product_brands'][] = [
                        'brand_id'   => (string)$b->id,
                        'brand_name' => (string)$b->name,
                    ];
                }
            }
            
            // Load models
            if (!empty($productModelsRaw)) {
                $modelsData = BrandModel::whereIn('id', $productModelsRaw)->get();

                foreach ($modelsData as $m) {
                    $product['product_models'][] = [
                        'id'   => (string)$m->id,
                        'name' => (string)$m->name,
                        'name_ar'   => (string)$m->brand_id,
                    ];
                }
            }
            
            // Load options
            if (!empty($productOptionsRaw)) {
            
                // If simple array of IDs, convert to array of arrays
                if (isset($productOptionsRaw[0]) && is_numeric($productOptionsRaw[0])) {
                    $productOptionsRaw = array_map(fn($id) => ['option_id' => $id], $productOptionsRaw);
                }
            
                $optionIds = array_column($productOptionsRaw, 'option_id');
            
                // Use the correct model
                $optionObjects = ModelOptions::whereIn('option_id', $optionIds)->get()->keyBy('option_id');
            
                foreach ($productOptionsRaw as $op) {
                    $optionRow = $optionObjects[$op['option_id']] ?? null;
                    $years = $op['years'] ?? [];
            
                    $product['product_options'][] = [
                        'option_id'   => (string)($op['option_id'] ?? ''),
                        'model_id'    => (string)($op['model_id'] ?? ($optionRow->model_id ?? '')),
                        'brand_id'    => (string)($op['brand_id'] ?? ($optionRow->brandModel->brand_id ?? '')),
                        'start_year'  => (string)($op['start_year'] ?? ($optionRow->start_year ?? '')),
                        'end_year'    => (string)($op['end_year'] ?? ($optionRow->end_year ?? '')),
                        'years'       => array_map('strval', $years),
                        'option_name' => $optionRow ? (string)$optionRow->option_name : '',
                    ];
            
                    // Add years to global years list
                    foreach ($years as $yr) {
                        $product['product_years'][] = (string)$yr;
                    }
                }
            }


            $product['product_brands']  = convert_all_elements_to_string($product['product_brands']);
            $product['product_models']  = convert_all_elements_to_string($product['product_models']);
            $product['product_options'] = convert_all_elements_to_string($product['product_options']);
            $product['product_years']   = convert_all_elements_to_string($product['product_years']);


            $product['share_link'] = url("share/product/" . $product_id );

            $product['specifications'] = convert_all_elements_to_string(ProductModel::get_product_specs($product_id));
            $product['product_details'] = convert_all_elements_to_string(ProductModel::get_product_details($product_id));
             $product['product_items'] = convert_all_elements_to_string(ProductModel::get_product_items($product_id));
             $product_features = ProductModel::with('features')->where('id',$product_id)->first();
        
            $product['item_details'] =(isset($product_features->features) && !empty($product_features->features->first()))? convert_all_elements_to_string( $product_features->features):[];
            $product['attribut_variations']=[];
            if(!empty($product['product_variant_id'])){
                $product_selected_attributes = ProductModel::getProductVariantAttributes($product['product_variant_id']);
            }else{
                $product_selected_attributes = [];
            }
            

            $product_variations = [];
            $product_attributes = ProductModel::getProductAttributeVals([$product['product_id']]);
            $selectedAttributes=ProductAttribute::where('product_id',$product['product_id'])->get();
            $attributes=( $selectedAttributes)?$selectedAttributes:[];
            foreach ($product_attributes as $attr_row) {
                if (array_key_exists($attr_row->attribute_id, $product_variations) === false) {
                    $product_variations[$attr_row->attribute_id] = [
                        'product_attribute_id' => $attr_row->product_attribute_id,
                        'attribute_id' => $attr_row->attribute_id,
                        'attribute_id' => $attr_row->attribute_id,
                        'attribute_type' => $attr_row->attribute_type,
                        'attribute_name' => $attr_row->attribute_name,
                        'attribute_values' => [],
                    ];
                    if ($attr_row->attribute_type === 'radio_button_group') {
                        $product_variations[$attr_row->attribute_id]['help_text_start'] = $attr_row->attribute_value_label;
                    }
                }
                if ($attr_row->attribute_type === 'radio_button_group') {
                    $product_variations[$attr_row->attribute_id]['help_text_end'] = $attr_row->attribute_value_label;
                }
                
                if (array_key_exists($attr_row->attribute_values_id, $product_variations[$attr_row->attribute_id]['attribute_values']) === false) {
                    $is_selected = 0;
                    if (array_key_exists($attr_row->attribute_id, $product_selected_attributes) && ($product_selected_attributes[$attr_row->attribute_id] == $attr_row->attribute_values_id)) {
                        $is_selected = 1;
                    }
                    $valueName = $attr_row->attribute_value_label ?: $attr_row->attribute_values;
                    $product_variations[$attr_row->attribute_id]['attribute_values'][$attr_row->attribute_values_id] = [
                        'attribute_value_id' => $attr_row->attribute_values_id,
                        'attribute_value_name' => $attr_row->attribute_values,
                        'product_attribute_id' => $attr_row->product_attribute_id,
                        'attribute_name' => $attr_row->attribute_name,
                        'is_selected' => $is_selected,
                    ];

                    $product['attribut_variations'][]=[
                        'attribute_value_id' => $attr_row->attribute_values_id,
                        'attribute_value_name' => $attr_row->attribute_values,
                        'product_attribute_id' => $attr_row->product_attribute_id,
                        'attribute_name' => $attr_row->attribute_name,
                        'is_selected' => $is_selected,
                    ];
                    if (!empty($attr_row->attribute_value_in)) {
                        $product_variations[$attr_row->attribute_id]['attribute_values'][$attr_row->attribute_values_id]['attribute_value_color'] = $attr_row->attribute_color;
                    }
                    if ($attr_row->attribute_type === 'radio_image') {
                        $t_image = $attr_row->attribute_value_image;

                        $product_variations[$attr_row->attribute_id]['attribute_values'][$attr_row->attribute_values_id]['attribute_value_image'] = $t_image;
                    }
                }
            }

            $product['product_variations'] = [];
            if (!empty($product_variations)) {
                $t_variations = array_values($product_variations);
                foreach ($t_variations as $k => $v) {
                    $t_variations[$k]['attribute_values'] = array_values($t_variations[$k]['attribute_values']);
                }
                $product["product_variations"] = convert_all_elements_to_string($t_variations);
            }

            $variable_products = ProductModel::select('product.id', 'product.product_name', 'product.product_type', 'product_selected_attribute_list.product_attribute_id as default_attribute_id', 'product.boxcount')
                ->join('product_selected_attribute_list', 'product_selected_attribute_list.product_id', '=', 'product.id')
                ->where('product.product_status', 1)->where('product.deleted', 0)->where('product_vender_id', $product['product_vendor_id'])->orderBy('created_at', 'desc')
                ->where('product.id', '=', $product_id)
                ->where('product_selected_attribute_list.product_attribute_id', '!=', $product_variant_id)->limit(4)->get();
                
            $pros = $this->product_inv($variable_products, $user);
            $product['variants_list'] = count($pros) ? convert_all_elements_to_string($pros) : [];
            
           // $may_like_list_products = ProductModel::select('product.id', 'product.product_name', 'product.product_type', 'default_attribute_id', 'product.boxcount','default_category_id')->where('product.product_status', 1)->where('product.deleted', 0)->where('default_category_id', $product['category_id'])->orderBy('created_at', 'desc')->where('product.id', '!=', $product_id)->limit(4)->get();
             
            
            
            
            
             $limit = $request->limit ?? 10;
            $offset = isset($request->page) ? ($request->page - 1) * $limit : 0;
    
            $where = [
                'deleted' => 0,
                'product_status' => 1,
            ];
    
           
            $filter['category_id'] = $product['category_id'];
    
            $may_like_list_products = ProductModel::products_list($where, $filter, $limit, $offset)->get();
            $product['similar_products'] = $may_like_list_products->count() ? convert_all_elements_to_string($this->product_inv($may_like_list_products, $user)) : [];
            
            $shop_products = ProductModel::select('product.id', 'product.product_name', 'product.product_type', 'default_attribute_id', 'product.boxcount')->where('product.product_status', 1)->where('product.deleted', 0)->where('product_vender_id', $product['product_vendor_id'])->orderBy('created_at', 'desc')->where('product.id', '!=', $product_id)->limit(4)->get();
            
            $product['all_products'] = $shop_products->count() ? convert_all_elements_to_string($this->product_inv($shop_products, $user)) : [];
        } else {
            $status = (string) 0;
            $product = [];
            $message = "No details found.";
        }
        
        $o_data['product_details'] = convert_all_elements_to_string($product);
       if(!empty($product['product_variant_id'])){
         $cart_condition = [
                    "device_cart_id" => $request->device_cart_id,
                    "product_id" => $product_id,
                    'product_attribute_id' => $product['product_variant_id']
                ];
        $cart=Cart::where($cart_condition)->first();
      
        $product['added_to_cart']=($cart)?'1':'0';
        $product['cart_quantity']=($cart)?$cart->quantity:'0';
        $product['cart_id']=($cart)?$cart->id:'0';

       }else{
            $cart_condition = [
                    "device_cart_id" => $request->device_cart_id,
                    "product_id" => $product_id,
                ];
        $cart=Cart::where($cart_condition)->first();
      
        $product['added_to_cart']=($cart)?'1':'0';
        $product['cart_quantity']=($cart)?$cart->quantity:'0';
        $product['cart_id']=($cart)?$cart->id:'0';
       }
     
        $product  = convert_all_elements_to_string($product);
        if ($user) {
            RecentlyViewedProduct::where('user_id', $user->id)
                ->where('product_id', $request->product_id)
                ->delete();

            // Step 2: Insert new entry with fresh timestamp
            RecentlyViewedProduct::create([
                'user_id'    => $user->id,
                'product_id' => $request->product_id,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
        if(!isset($product['rating_details']) || count( (array)$product['rating_details'])  == 0)
        {
            $product['rating_details'] = [];  
        }
        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => $product], 200);
    }

    public function getProductRatings_old(Request $request)
    {
        $product_id = $request->product_id;

        $validator = Validator::make($request->all(), [
            'product_id' => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => "0",
                'message' => "Validation error occurred",
                'errors' => (object) $validator->messages(),
            ], 200);
        }

        // Fetch ratings
        $ratings = Rating::where('product_id', $product_id)->get();

        $avg_rating = $ratings->count() > 0
            ? number_format($ratings->avg('rating'), 1, '.', '')
            : "0.0";

        return response()->json([
            'status' => "1",
            'message' => "Ratings fetched successfully",
            'errors' => (object) [],
            'oData' => [
                'avg_rating' => $avg_rating,
                'rating_count' => $ratings->count(),
                'ratings_list' => convert_all_elements_to_string($ratings),
            ],
        ], 200);
    }
    public function getProductRatings(Request $request)
    {
        $product_id = $request->product_id;
    
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|numeric|min:1',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => "0",
                'message' => "Validation error occurred",
                'errors' => (object) $validator->messages(),
            ], 200);
        }
    
        // Fetch ratings with user info, ordered descending
        $ratings = Rating::with('user')
            ->where('product_id', $product_id)
            ->orderBy('id', 'desc')
            ->get();
    
        // Inject user name and email
        $ratings = $ratings->map(function ($rating) {
            $rating->name = $rating->user ? trim($rating->user->first_name . ' ' . $rating->user->last_name) : '';
            $rating->user_email = $rating->user->email ?? '';
            return $rating;
        });
    
        $avg_rating = $ratings->count() > 0
            ? number_format($ratings->avg('rating'), 1, '.', '')
            : "0.0";
    
        return response()->json([
            'status' => "1",
            'message' => "Ratings fetched successfully",
            'errors' => (object) [],
            'oData' => [
                'avg_rating' => $avg_rating,
                'rating_count' => $ratings->count(),
                'ratings_list' => convert_all_elements_to_string($ratings),
            ],
        ], 200);
    }


    public function allSimilarProducts(Request $request)
    {
        $product_id = $request->product_id;
        $access_token = $request->access_token;
         $o_data = [];
    
        // Validate input
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|numeric|min:0|not_in:0',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => "0",
                'message' => "Validation error occurred",
                'errors' => (object) $validator->messages(),
            ], 200);
        }
    
        // Authenticate User (optional, based on your logic)
        $user = User::where('user_access_token', $access_token)->first();
    
        $current_product = ProductModel::find($product_id);
    
        if (!$current_product) {
            return response()->json([
                'status' => "0",
                'message' => "Product not found",
                'errors' => (object) [],
            ], 200);
        }
    
        // Fetch all similar products (same category, excluding current product)
        $limit = $request->limit ?? 10;
            $offset = isset($request->page) ? ($request->page - 1) * $limit : 0;
    
            $where = [
                'deleted' => 0,
                'product_status' => 1,
            ];
    
           
            $filter['category_id'] = $current_product->category_id;
    
            $may_like_list_products = ProductModel::products_list($where, $filter, $limit, $offset)->get();
            $o_data['similar_products'] = $may_like_list_products->count() ? convert_all_elements_to_string($this->product_inv($may_like_list_products, $user)) : [];
    
        return response()->json([
            'status' => "1",
            'message' => "Similar products fetched successfully",
            'errors' => (object) [],
            'oData' => $o_data
        ], 200);
    }

    public function featured_product_details(Request $request)
    {

        $status = (string) 1;
        $message = "";
        $errors = [];
        $product = [];
        $o_data = [];
        $stores = [];
        $validator = Validator::make($request->all(), [
            'master_product_id' => 'required|numeric|min:0|not_in:0',
        ]);

        if ($validator->fails()) {
            $message = "Validation error occured";
            $errors = $validator->messages();
            return response()->json([
                'status' => (string) 0,
                'message' => $message,
                'errors' => (object) $errors,
            ], 200);
        }

        $access_token = $request->access_token;
        $user = User::where('user_access_token', $access_token)->first();
        $master_product_id = $request->master_product_id;


        // $featuredproduct = FeaturedProducts::select('featured_products.*','product_master.name','featured_products.id as id')
        // ->join('product_master','product_master.id','=','featured_products.master_product')
        // ->join('product','product.master_product','=','featured_products.master_product')
        // ->where(['product.deleted'=>0,'product.product_status'=>1])
        // ->distinct('product_master.id')->first();
        $featuredproduct = FeaturedProducts::select('featured_products.*', 'product_master.name')->where('featured_products.master_product', $master_product_id)
            ->join('product_master', 'product_master.id', '=', 'featured_products.master_product')->first();

        if ($featuredproduct) {

            $img = [];
            $featuredproductimage   = FeaturedProductsImg::select('image')->where('featured_product_id', $featuredproduct->id)->get();
            foreach ($featuredproductimage as $key => $value) {
                $img[] = asset($value->image);
            }

            $product = $featuredproduct;
            $product->image = $img;

            $where = [];
            $limit = isset($request->limit) ? $request->limit : 10;
            $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;
            $filter['master_product_id'] = $request->master_product_id;
            $stores = VendorDetailsModel::get_stores_for_featured($where, $filter, $limit, $offset)->get();

            foreach ($stores as $key => $val) {
                $stores[$key]->logo = asset($val->logo);
                $stores[$key]->cover_image = asset($val->cover_image);
                $stores[$key]->is_liked = 0;
                $stores[$key]->rating = 0;
                if ($user) {
                    $is_liked = Likes::where(['vendor_id' => $val->id, 'user_id' => $user->id])->count();
                    if ($is_liked) {
                        $stores[$key]->is_liked = 1;
                    }
                }
            }

            $status = (string) 1;
            $o_data['product_details'] = $product;
            $o_data['pharmacies']      = $stores;
            if (empty($stores)) {
                $o_data['pharmacies']      = [];
            }
        } else {
            $status = (string) 0;
            $product = [];
            $message = "No product found.";
        }


        $o_data = convert_all_elements_to_string($o_data);
        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => (object) $o_data], 200);
    }

    public function list_moda_products(Request $request)
    {
        $status = (string) 1;
        $message = "";
        $o_data = [];
        $errors = [];
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'moda_sub_category' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            $message = "Validation error occured";
            $errors = $validator->messages();
            return response()->json([
                'status' => (string) 0,
                'message' => $message,
                'errors' => (object) $errors,
            ], 200);
        }

        $user_id = $this->validateAccesToken($request->access_token);
        $user = User::where('id', $user_id)->first();
        $limit = isset($request->limit) ? $request->limit : 10;
        $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;

        $where['product.deleted'] = 0;
        $where['product.product_status'] = 1;
        $where['product.moda_sub_category'] = $request->moda_sub_category;
        $where['moda_sub_categories.gender'] = $user->gender;

        $filter['search_text'] = $request->search_text;
        $filter['store_id'] = $request->store_id;
        $filter['sort_by_price'] = $request->sort_by_price;
        $filter['sort_by_newest'] = $request->sort_by_newest;

        $list = ProductModel::moda_products_list($where, $filter, $limit, $offset)->get();

        $products = $this->product_inv($list, $user);
        $moda_sub_category = ModaSubCategories::select('id', 'name')->where('id', $request->moda_sub_category)->first();
        $o_data['moda_sub_category'] = $moda_sub_category;
        $o_data['list'] = $products;

        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => $o_data], 200);
    }
    
    
    public function categoryDetail(Request $request){
        
         $status = (string) 1;
        $message = "";
        $o_data = [];
        $errors = [];
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'category_id' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            $message = "Validation error occured";
            $errors = $validator->messages();
            return response()->json([
                'status' => (string) 0,
                'message' => $message,
                'errors' => (object) $errors,
            ], 200);
        }

        $user_id = $this->validateAccesToken($request->access_token);
        $user = User::where('id', $user_id)->first();
        $limit = isset($request->limit) ? $request->limit : 10;
        $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;
        $category=Categories::with('products','products.selectedAttributes')->where('id',$request->category_id)->first();
        $o_data['category']=$category;
         $where['trending'] = 1;
          $filter = [];
      
        $limit=5;

        $trending_list = ProductModel::products_list($where, $filter, $limit, $offset)->get();
        $products_trending = $this->product_inv($trending_list, $user);
        $trending_list =  $products_trending->count() ? convert_all_elements_to_string($products_trending) : [];
          $o_data['trending_now'] =$trending_list;
         return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => $o_data], 200);    
    }
    
    public function ProductDetail(Request $request){
        
        
         $status = (string) 1;
        $message = "";
        $o_data = [];
        $errors = [];
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'product_id' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            $message = "Validation error occured";
            $errors = $validator->messages();
            return response()->json([
                'status' => (string) 0,
                'message' => $message,
                'errors' => (object) $errors,
            ], 200);
        }

        $user_id = $this->validateAccesToken($request->access_token);
        $user = User::where('id', $user_id)->first();
        if(empty($user)){
            $user_id = null;
        }
        $limit = isset($request->limit) ? $request->limit : 10;
        $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;
        $product=ProductModel::with('selectedAttributes')->where('id',$request->product_id)->first();
        // $video_url = $product->video;
        // $video_thumbnail = $product->thumbnail;

        // $product->video_url = !empty($video_url) ? get_uploaded_image_url($video_url, 'product_image_upload_dir') : '';
        // $product->video_thumbnail = !empty($video_thumbnail) ? get_uploaded_image_url($video_thumbnail, 'product_image_upload_dir') : '';



        // $personalization = Personalization::where('user_id', $user_id)
        // ->where('product_id', $request->product_id)
        // ->first();
        $cookie_id = $request->cookie('user_cookie_id') ?? Str::uuid()->toString();
        $personalization = "";

        // Merge values into the product model
        $product->personalize_id = $personalization ? (string) $personalization->id : "";
        $product->notes = $personalization ? (string) $personalization->notes : "";
        $product->uploaded_file_name = $personalization ? (string) $personalization->uploaded_file_path : "";
        $product->uploaded_file_url = ($personalization && $personalization->uploaded_file_path)
            ? get_uploaded_image_url($personalization->uploaded_file_path, 'product_image_upload_dir')
            : "";
         $o_data['product']=$product;
        if ($user_id ) {
            RecentlyViewedProduct::where('user_id', $user_id)
                ->where('product_id', $request->product_id)
                ->delete();

            // Step 2: Insert new entry with fresh timestamp
            RecentlyViewedProduct::create([
                'user_id'    => $user_id,
                'product_id' => $request->product_id,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
       
         return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => $o_data], 200);    
    }
    
    public function new_list(Request $request)
{
    $status = (string) 1;
    $message = "";
    $o_data = [];
    $errors = [];

    $validator = Validator::make($request->all(), []);
    if ($validator->fails()) {
        return response()->json([
            'status' => (string) 0,
            'message' => "Validation error occurred",
            'errors' => (object) $validator->messages(),
        ], 200);
    }

    $access_token = $request->access_token;
    $limit = $request->limit ?? 10;
    $offset = isset($request->page) ? ($request->page - 1) * $limit : 0;

    $where = [
        'deleted' => 0,
        'product_status' => 1
    ];

    $filter = [
        'search_text'   => $request->search_text,
        'vendor_id'     => $request->vendor_id,
        'activity_id'   => $request->activity_id,
        'category_id'   => $request->category_id,
        'category_ids'  => $request->category_ids,
        'start_price'   => $request->start_price,
        'end_price'     => $request->end_price,
        'ratting'       => $request->ratting,
        'cuisines_ids'  => $request->cuisines_ids,
    ];

    $price_order = $request->price_order;
    $product_name = $request->product_name;
    $top_rated = $request->top_rated;

    // Get product list
    $list = ProductModel::products_list($where, $filter, $limit, $offset, [], $price_order, $product_name, $top_rated)->get();
    $count=$list->count();
    // Get logged-in user
    $user = User::where('user_access_token', $access_token)->first();

    // Process product inventory and user likes
    $products = $this->product_inv($list, $user);

    // ✅ Group products by vendor while keeping full product structure
    $grouped = [];

    foreach ($products as $product) {
        $vendor_id = $product->product_vender_id;
       
        $vendor_name = $product->name ?? 'Unknown Vendor';
        $where=[];
        $filter=[];
        $where['vendor_details.user_id']=$product->product_vender_id;
        $store = VendorDetailsModel::get_stores($where, $filter, $limit, $offset)->first();
        
         if($store){
          
        
        
           
            
            
           
             $exiting_store = Stores::where(['vendor_id' => $store->id])->first(); 

            $store->logo = isset($exiting_store->logo)?$exiting_store->logo:asset($store->logo);

           $store->is_liked = 0;
           $store->is_followed = 0;
            // $stores[$key]->rating = number_format(0, 1, '.', '');
            // $stores[$key]->rating_count = 0;
            if ($user) {
                $is_liked = Likes::where(['vendor_id' => $store->id, 'user_id' => $user->id])->count();
                if ($is_liked) {
                    $store->is_liked = 1;
                    $store->is_followed = 1;
                }
            }
            $store->rating = number_format(Rating::avg_rating(['vendor_id'=>$store->id]), 1, '.', '');
           $store->rating_count = Rating::where('vendor_id',$store->id)->get()->count();
           $store->location=($store->location)?$store->location:'Location Not Found';
           $store->store_info = $exiting_store;
           // unset($stores[$key]->cover_image);
            unset($store->latitude);
            unset($store->longitude);
            //unset($stores[$key]->location);

            $vendor = VendorModel::find($store->id);
           $store->is_dinein =  (string)($vendor->is_dinein ?? '0');
            $store->is_delivery =  (string)($vendor->is_delivery ?? '0');
         }

       

        if (!isset($grouped[$vendor_id])) {
            $grouped[$vendor_id] = [
                'vendor_id' => (string) $vendor_id,
                'store_details' => $store,
                'products' => []
            ];
        }

        // Add default placeholder image path
        $product->image_path = "https://d3yyal9qow7g9.cloudfront.net/products/placeholder.png";

        // Convert all fields to strings recursively
        $grouped[$vendor_id]['products'][] = convert_all_elements_to_string($product);
    }

    $o_data['list'] = array_values($grouped); // Reindex numerically for JSON
    $o_data['product_count'] = $count; // Reindex numerically for JSON

    return response()->json([
        'status' => $status,
        'message' => $message,
        'errors' => (object) $errors,
        'oData' => $o_data
    ], 200);
}
}