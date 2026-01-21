<?php

namespace App\Http\Controllers\Api\v2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorDetailsModel;
use App\Models\User;
use App\Models\Likes;
use App\Models\BannerModel;
use App\Models\Categories;
use App\Models\ProductModel;
use App\Models\Service;
use App\Models\FeaturedProducts;
use App\Models\Rating;
use App\Models\FeaturedProductsImg;
use App\Models\ServiceCategories;
use App\Models\ActivityType;
use App\Models\ServicePrice;
use App\Models\PromotionBanners;
use App\Models\AppHomeSection;
use App\Models\BrandModel;
use App\Models\HomeManagementModel;
use App\Models\WebBannerModel;
use Validator,DB;

class HomeController extends Controller
{

    public function get_promotions(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $list = PromotionBanners::where(['status'=>1])->orderBy('id','desc')->get();
        if($list->count() > 0){
            $status = "1";
            $message = "data listed";
            $o_data['list'] = convert_all_elements_to_string($list->toArray());
        }else{
            $message = "no data to list";
        }
        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => (object)$o_data], 200);
    }
    public function get_home_search(REQUEST $request){
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'search_key'=>'required',
        ],[
            'search_key.required'=>'Search key required'
        ]);

        if ($validator->fails()) {
            $message = "Validation error occured";
            $errors = $validator->messages();
        }else{
            $search_key = $request->search_key;
            $page = $request->page??1;
            $limit=$request->limit??10;
            $offset = ($page - 1) * $limit;

            // $model1Query = VendorDetailsModel::select(['id', 'company_name as name'])->addSelect(DB::raw("'store' as nav_type"))->addSelect(DB::raw("'own' as store_name"));
            // $model2Query = Service::select(['service.id', 'name','vendor_details.company_name as store_name'])->join('vendor_services','vendor_services.service_id','=','service.id')->join('vendor_details','vendor_details.id','=','vendor_services.vendor_id')->addSelect(DB::raw("'service' as nav_type"));
            // $model3Query = ProductModel::select(['product.id', 'product_name as name','vendor_details.company_name as store_name'])->join('vendor_details','vendor_details.id','=','product.product_vender_id')->addSelect(DB::raw("'product' as nav_type"));
            $category_filter = ServiceCategories::join('service_category_selected','service_category_selected.category_id','=','service_category.id')->select('*')->whereRaw("lower(name) ilike '%".strtolower($search_key)."%' ")->get();
            $filter_sevice_ids = [];
            if($category_filter->count() > 0){
                $category_filter = $category_filter->toArray();
                $filter_sevice_ids = array_column($category_filter,'service_id');
            }
            

            $model1Query = VendorDetailsModel::select(['user_id as id', 'company_name as name'])->addSelect(DB::raw("'own' as store_name"))->addSelect(DB::raw("NULL as product_featured_image"))->addSelect(DB::raw("'store' as nav_type"))->join('users','users.id','=','vendor_details.user_id')->whereNotIn('users.activity_id',[1,6,4]);
            $model2Query = Service::select(['service.id', 'service.name','vendor_details.company_name as store_name'])->addSelect(DB::raw("NULL as product_featured_image"))->addSelect(DB::raw("'service' as nav_type"))->join('vendor_services','vendor_services.service_id','=','service.id')->leftjoin('vendor_details','vendor_details.user_id','=','vendor_services.vendor_id')->where(['service.active'=>1,'service.deleted'=>0])->distinct('service.id');
            $model3Query = ProductModel::select(['product.id', 'product_name as name','vendor_details.company_name as store_name', 'product.product_featured_image'])->leftJoin('vendor_details','vendor_details.user_id','=','product.product_vender_id')->addSelect(DB::raw("'product' as nav_type"))->where(['product.deleted'=>0,'product.product_status'=>1]);
            
            $main_service_search_result = $model2Query->get()->toArray();
            $selcted_ids = array_column($main_service_search_result,'id');
            $model4Query = Service::select(['service.id', 'service.name','vendor_details.company_name as store_name'])->addSelect(DB::raw("NULL as product_featured_image"))->addSelect(DB::raw("'service' as nav_type"))->join('vendor_services','vendor_services.service_id','=','service.id')->leftjoin('vendor_details','vendor_details.user_id','=','vendor_services.vendor_id')->where(['service.active'=>1,'service.deleted'=>0])->whereIn('service.id',$filter_sevice_ids)->whereNotIn('service.id',$selcted_ids);
            
            if($search_key != ''){
                $model1Query->whereRaw("lower(company_name) ilike '%".strtolower($search_key)."%' ");
            }
            if($search_key != ''){
                $model2Query->whereRaw("lower(name) ilike '%".strtolower($search_key)."%' ");
            }
            if($search_key != ''){
                $model3Query->whereRaw("lower(product_name) ilike '%".strtolower($search_key)."%' ");
            }
            
            
            $unionedQuery = $model1Query->union($model2Query)->union($model3Query)->union($model4Query);
            //echo $unionedQuery->toSql(); 
            $results = DB::table(DB::raw("({$unionedQuery->toSql()}) as combined"))
                        ->mergeBindings($unionedQuery->getQuery())->take($limit)->skip($offset)
                        ->get();
            if($results->count() > 0){
                $result = [];
                foreach($results as $item){
                    $resp = ['id'=>$item->id,'name'=>$item->name,'type'=>$item->nav_type];
                    if($item->nav_type=='product' || $item->nav_type == "service"){
                        $resp['display_name'] = $item->name."- ".$item->store_name;
                    }else{
                        $resp['display_name'] = $item->name;
                    }

                    // Add complete product details if it's a product
                    if($item->nav_type == 'product'){
                        $productInfo = ProductModel::getProductInfo($item->id);
                        $product = $productInfo ? $productInfo[0] : null;
                        if($product) {
                            $resp['product_featured_image'] = $item->product_featured_image ?? '';
                            $resp['image_path'] = $product->image_path ?? '';
                            $resp['product_desc_short'] = $product->product_desc_short ?? '';
                            $resp['product_desc_full'] = $product->product_desc_full ?? '';
                            $resp['regular_price'] = $product->regular_price ?? '';
                            $resp['sale_price'] = $product->sale_price ?? '';
                            $resp['stock_quantity'] = $product->stock_quantity ?? '';
                            $resp['product_status'] = $product->product_status ?? '';
                            $resp['product_type'] = $product->product_type ?? '';

                            // Get product images (comma-separated from image field)
                            $productImages = [];
                            if(!empty($product->image)) {
                                $imageList = explode(",", $product->image);
                                $productImages = array_filter($imageList);
                            }

                            // Also check product_docs table for additional images
                            $docs = \App\Models\ProductDocsModel::where('product_id', $item->id)->get();
                            if($docs->count() > 0) {
                                foreach($docs as $doc) {
                                    if(!empty($doc->doc_path)) {
                                        $productImages[] = $doc->doc_path;
                                    }
                                }
                            }

                            $resp['product_images'] = $productImages;

                            // Get brand information
                            if($product->product_brand_id) {
                                $brand = \App\Models\BrandModel::find($product->product_brand_id);
                                $resp['brand'] = $brand ? [
                                    'id' => $brand->id,
                                    'name' => $brand->name,
                                    'logo' => $brand->logo ?? ''
                                ] : null;
                            } else {
                                $resp['brand'] = null;
                            }

                            // Get category information
                            $categories = ProductModel::get_product_categories($item->id);
                            $resp['categories'] = $categories ? array_map(function($cat) {
                                return [
                                    'id' => $cat->category_id,
                                    'name' => $cat->name ?? ''
                                ];
                            }, $categories) : [];
                        }
                    }

                    $result[]= $resp;
                }
                $o_data['list'] = convert_all_elements_to_string($result);
                $status = "1";
                $message = "data fetched successfully";
            }else{
                $message = "no data to list";
            }
            
        }


        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => (object)$o_data], 200);
    }
    public function index_new(REQUEST $request){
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
        $user = User::where('user_access_token', $access_token)->first();
        
        //banner 
        $type = [1,2,4];
        $activity = [0,7,6];
        $banner  = BannerModel::where(['active' => 1,'banner_type' => 1])->whereIn('type',$type)->whereIn('activity',$activity)->get();
        foreach ($banner as $key => $val) {
            $banner[$key]->banner_image = url(config('global.upload_path') . config('global.banner_image_upload_dir') . $val->banner_image);
            unset($banner[$key]->active);
            unset($banner[$key]->created_by);
            unset($banner[$key]->updated_by);
            unset($banner[$key]->created_at);
            unset($banner[$key]->updated_at);
        }
        //banner END
        $activities  = ActivityType::where(['deleted' => '0','status' => '1'])->orderBy('sort_order', 'asc')->select('id','name','description','logo')->get();
        
        //dynamic section start
        $dynamic_contents = [];
        $list = AppHomeSection::where(['status'=>1])->orderBy('sort_order','asc')->get();
        $o_data['dynamic_list'] = $list->toArray();
        //dynamic end
        
        $con = \App\Models\ContactUsSetting::first();

        $o_data['transport_website_link']  = $con->transport_website_link;

        $o_data['mobile']    = $con->mobile;
        $o_data['email']    = $con->email;
        $o_data['twitter']    = $con->twitter;
        $o_data['instagram']    = $con->instagram;
        $o_data['facebook']   = $con->facebook;
        $o_data['youtube']   = $con->youtube;
        $o_data['linkedin']   = $con->linkedin;
        


        $o_data['banner']  = $banner;
        $o_data['activities']  = $activities;
        
        $o_data = convert_all_elements_to_string($o_data);

        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => convert_all_elements_to_string($o_data)], 200);
    }
    function index(Request $request)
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
        $user = User::where('user_access_token', $access_token)->first();
        $limit = isset($request->limit) ? $request->limit : 10;
        $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;

        $where = [];
        $params = [];
        $filter['search_text'] = $request->search_text;
        $filter['emirate_id']  = $request->emirate_id;
        $filter['city_id']     = $request->city_id;


        //banner 
        $type = [1,2,4];
        $activity = [0,7,6];
        //$banner  = BannerModel::where(['active' => 1,'banner_type' => 1])->whereIn('type',$type)->whereIn('activity',$activity)->get();
        $banner  = BannerModel::where(['active' => 1,'banner_type' => 1])->whereIn('type',$type)->get();
        foreach ($banner as $key => $val) {
            $banner[$key]->banner_image = url(config('global.upload_path') . config('global.banner_image_upload_dir') . $val->banner_image);
            unset($banner[$key]->active);
            unset($banner[$key]->created_by);
            unset($banner[$key]->updated_by);
            unset($banner[$key]->created_at);
            unset($banner[$key]->updated_at);
        }
        //banner END
        $activities  = ActivityType::where(['deleted' => '0','status' => '1'])->orderBy('sort_order', 'asc')->select('id','name','description','logo')->get();

        // foreach ($activities as $key => $val) {
        //     unset($activities[$key]->activity_type_image);
        //     unset($activities[$key]->capitalized_name);
        // }
        

        //services 
       // DB::enableQueryLog();



       $categories = ServiceCategories::where(['active'=>1,'deleted'=>0,'parent_id'=>0])->limit(20)
       ->get();
       $categorieslist = [];
       $key = 0;
       foreach ($categories as $value) {
           $count = ServiceCategories::join('service_category_selected','service_category_selected.category_id','=','service_category.id')
           ->join('service','service.id','=','service_category_selected.service_id')
           //->join('service_price','service_price.service_id','=','service.id')
           ->whereRaw("service.id in (select service_id from service_category_selected where category_id = '".$value->id."' or category_id in (select id from service_category where parent_id='".$value->id."')) ")
           ->where(['service.deleted'=>0,'service.active'=>1])
           //->where(['service_price.state'=>$request->emirate_id,'service_price.city'=>$request->city_id])
           ->get()->count();
           
           if($count > 0)
           {
             $categorieslist[$key] = new \stdClass;
             $categorieslist[$key]->id = $value->id;
             $categorieslist[$key]->name = $value->name;
             $categorieslist[$key]->image = $value->image;
             $categorieslist[$key]->description = (string) $value->description; 
             $categorieslist[$key]->sub_categories = ServiceCategories::select('service_category.id','service_category.name','service_category.image')
                                                   ->join('service_category_selected','service_category_selected.category_id','=','service_category.id')
                                                   ->join('service','service.id','=','service_category_selected.service_id')
                                                   //->join('service_price','service_price.service_id','=','service.id')
                                                   ->whereRaw("service.id in (select service_id from service_category_selected where category_id = '".$value->id."' or category_id in (select id from service_category where parent_id='".$value->id."')) ")
                                                   ->where(['service.deleted'=>0,'service.active'=>1])
                                                   //->where(['service_price.state'=>$request->emirate_id,'service_price.city'=>$request->city_id])
                                                   ->where(['service_category.active'=>1,'service_category.deleted'=>0,'parent_id'=>$value->id])
                                                   ->distinct('id')
             ->get(); 
             $key++;
           }
       
       }
       $serviceCategories = convert_all_elements_to_string($categorieslist);

        //services END

        $con = \App\Models\ContactUsSetting::first();

        $o_data['transport_website_link']  = $con->transport_website_link;

        $o_data['mobile']    = $con->mobile;
        $o_data['email']    = $con->email;
        $o_data['twitter']    = $con->twitter;
        $o_data['instagram']    = $con->instagram;
        $o_data['facebook']   = $con->facebook;
        $o_data['youtube']   = $con->youtube;
        $o_data['linkedin']   = $con->linkedin;
        


        // Home Management Sections
        $homeSections = HomeManagementModel::where('active', 1)->orderBy('sort_order')->get();
        $homeContent = [];

        foreach ($homeSections as $section) {
            $sectionData = [
                'home_management_id' => $section->id,
                'name' => $section->name,
                'type' => $section->type,
                'items' => [],
            ];

            switch ($section->type) {
                case 'product':
                    $productIds = is_array($section->product_ids) ? $section->product_ids : json_decode($section->product_ids, true);
                    if (!empty($productIds)) {
                        $products = ProductModel::whereIn('id', $productIds)
                            ->where('deleted', 0)
                            ->select('id', 'product_name', 'product_featured_image', 'product_desc_short')
                            ->get();
                        $sectionData['items'] = convert_all_elements_to_string($products->toArray());
                    }
                    break;

                case 'banner':
                    $bannerIds = is_array($section->banner_ids) ? $section->banner_ids : json_decode($section->banner_ids, true);
                    if (!empty($bannerIds)) {
                        $banners = WebBannerModel::whereIn('id', $bannerIds)
                            ->select('id', 'name', 'banner_image', 'button_link')
                            ->get();
                        $sectionData['items'] = convert_all_elements_to_string($banners->toArray());
                    }
                    break;

                case 'category_section':
                    $categoryIds = is_array($section->category_section_ids) ? $section->category_section_ids : json_decode($section->category_section_ids, true);
                    if (!empty($categoryIds)) {
                        $categories = Categories::whereIn('id', $categoryIds)
                            ->where('deleted', 0)
                            ->select('id', 'name', 'image', 'sub_title')
                            ->get();
                        $sectionData['items'] = convert_all_elements_to_string($categories->toArray());
                    }
                    break;

                case 'slider':
                    $sliderIds = is_array($section->slider_ids) ? $section->slider_ids : json_decode($section->slider_ids, true);
                    if (!empty($sliderIds)) {
                        $sliders = BannerModel::whereIn('id', $sliderIds)
                            ->where('active', 1)
                            ->select('id', 'banner_title as name', 'banner_image as image')
                            ->get();
                        // Process banner images like the existing banner logic
                        foreach ($sliders as $slider) {
                            $slider->image = url(config('global.upload_path') . config('global.banner_image_upload_dir') . $slider->image);
                        }
                        $sectionData['items'] = convert_all_elements_to_string($sliders->toArray());
                    }
                    break;

                case 'category':
                    if ($section->category_id) {
                        $category = Categories::where('id', $section->category_id)
                            ->where('deleted', 0)
                            ->select('id', 'name', 'image', 'sub_title')
                            ->first();
                        if ($category) {
                            $sectionData['items'] = [convert_all_elements_to_string($category->toArray())];
                        }
                    }
                    break;
            }

            $homeContent[] = $sectionData;
        }

        $o_data['banner']  = $banner;
        $o_data['activities']  = $activities;
        $o_data['serviceCategories']  = $serviceCategories;
        $o_data['homeSections']  = $homeContent; // Add home management sections

        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => convert_all_elements_to_string($o_data)], 200);
    }

    public function get_home_brands(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $brands = BrandModel::where(['deleted' => 0, 'active' => 1])
                ->select('id', 'name', 'slug', 'logo')
                ->orderBy('name', 'asc')
                ->get();

            if ($brands->count() > 0) {
                $status = "1";
                $message = "Brands listed successfully";
                $o_data['brands'] = convert_all_elements_to_string($brands->toArray());
            } else {
                $message = "No brands found";
            }
        } catch (\Exception $e) {
            $message = "Error fetching brands: " . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => (object) $errors,
            'oData' => (object) $o_data
        ], 200);
    }
}