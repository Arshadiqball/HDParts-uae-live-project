<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorDetailsModel;
use App\Models\User;
use App\Models\Likes;
use App\Models\BannerModel;
use App\Models\Categories;
use App\Models\VendorFollower;
use App\Models\ProductModel;
use App\Models\Service;
use App\Models\FeaturedProducts;
use App\Models\Rating;
use App\Models\FeaturedProductsImg;
use App\Models\ServiceCategories;
use App\Models\ActivityType;
use App\Models\ServicePrice;
use App\Models\RecentlyViewedProduct;
use App\Models\PromotionBanners;
use App\Models\VendorModel;
use App\Models\HomeManagementModel;
use App\Models\Stores;
use App\Models\WebBannerModel;
use App\Models\BrandModel;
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
            

            $model1Query = VendorDetailsModel::select(['user_id as id', 'company_name as name'])->addSelect(DB::raw("'own' as store_name"))->addSelect(DB::raw("'store' as nav_type"))->join('users','users.id','=','vendor_details.user_id')->whereNotIn('users.activity_id',[1,6,4]);
            $model2Query = Service::select(['service.id', 'service.name','vendor_details.company_name as store_name'])->addSelect(DB::raw("'service' as nav_type"))->join('vendor_services','vendor_services.service_id','=','service.id')->leftjoin('vendor_details','vendor_details.user_id','=','vendor_services.vendor_id')->where(['service.active'=>1,'service.deleted'=>0])->distinct('service.id');
            $model3Query = ProductModel::select(['product.id', 'product_name as name','vendor_details.company_name as store_name'])->leftJoin('vendor_details','vendor_details.user_id','=','product.product_vender_id')->addSelect(DB::raw("'product' as nav_type"))->where(['product.deleted'=>0,'product.product_status'=>1]);
            
            $main_service_search_result = $model2Query->get()->toArray();
            $selcted_ids = array_column($main_service_search_result,'id');
            $model4Query = Service::select(['service.id', 'service.name','vendor_details.company_name as store_name'])->addSelect(DB::raw("'service' as nav_type"))->join('vendor_services','vendor_services.service_id','=','service.id')->leftjoin('vendor_details','vendor_details.user_id','=','vendor_services.vendor_id')->where(['service.active'=>1,'service.deleted'=>0])->whereIn('service.id',$filter_sevice_ids)->whereNotIn('service.id',$selcted_ids);
            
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

    function getGiftCatgories(Request $request){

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

        $limit = isset($request->limit) ? $request->limit : 10;
        $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;
        $access_token = $request->access_token;
        $user = User::where('user_access_token', $access_token)->first();

        $type = [1,2,4];
        $activity = [0,7,6];

         $banner  = BannerModel::where(['active' => 1,'is_type_gift' => 1,'banner_type' => 1])->whereIn('type',$type)->whereIn('activity',$activity)->get();
         $banner_obj=$banner;
         if($banner_obj->first()){
        foreach ($banner as $key => $val) {
            $banner[$key]->banner_image ='https://handwi.com/public/banner_images/'.$val->banner_image;//url(config('global.upload_path') . config('global.banner_image_upload_dir') . $val->banner_image);
            unset($banner[$key]->active);
            unset($banner[$key]->created_by);
            unset($banner[$key]->updated_by);
            unset($banner[$key]->created_at);
            unset($banner[$key]->updated_at);
        }
        if(!empty($banner)){
        $o_data['banner']  = ($banner)?$banner:[];
        }
         }

        $parent_categories = Categories::where(['is_gift'=>1,'deleted'=>0,'active'=>1,'parent_id'=>0]);

        if(request()->activity_id){
            $parent_categories->where('activity_id',request()->activity_id);
        }else{
            $parent_categories->whereIn('activity_id',[7,3]);
        }
        $parent_categories_list =  $parent_categories = $parent_categories->get()->toArray();


        $parent_categories_list = Categories::where(['deleted'=>0,'active'=>1,'is_gift'=>1])->where('parent_id','!=',0);
        if(request()->activity_id){
            $parent_categories_list->where('activity_id',request()->activity_id);
        }
        $parent_categories_list = $parent_categories_list->get()->toArray();

        $o_data['categories_list']  = $parent_categories;
        $limit=5;

        $o_data['gift_page_products']=[];
        $o_data['gift_page_products']['below_products']=[];
        $gift_categories=Categories::with('products','products.selectedAttributes')->where('show_gift_page',1)->get();
       if(!empty( $gift_categories->first())){
        
        $products_new_arrivals = Categories::with('products','products.selectedAttributes')->where('id', $gift_categories->first()->id)->first();
       
        $o_data['gift_page_products']['top_products'] = $products_new_arrivals?$products_new_arrivals:[];
       
       }

       if(!empty( $gift_categories->first())){

        foreach($gift_categories as $gift_category){
            if($gift_category->id!=$gift_categories->first()->id){
            $products_new_arrivals = Categories::with('products','products.selectedAttributes')->where('id', $gift_category->id)->first();
             $o_data['gift_page_products']['below_products'][] = $products_new_arrivals ?$products_new_arrivals : [];
            }
        }


       }
        $o_data=convert_all_elements_to_string($o_data);
       if( empty($banner_obj->first())){
        $o_data['banner']  = [];
        }

        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => $o_data], 200);
  
    }
    public function getAllCategories_old(Request $request){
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
        
        $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0]);

        if(request()->activity_id){
            $parent_categories->where('activity_id',request()->activity_id);
        }else{
            $parent_categories->whereIn('activity_id',[7,3]);
        }
         if ($request->has('search_text') && !empty($request->search_text)) {
            $searchText = $request->search_text;
            $parent_categories->whereRaw("LOWER(name) LIKE ?", ['%' . strtolower($searchText) . '%']);


            

        }
        $parent_categories_list =  $parent_categories = $parent_categories->get()->toArray();


        $parent_categories_list = Categories::where(['deleted'=>0,'active'=>1])->where('parent_id','!=',0);
        if(request()->activity_id){
            $parent_categories_list->where('activity_id',request()->activity_id);
        }
        if ($request->has('search_text') && !empty($request->search_text)) {
            $searchText = $request->search_text;
            $parent_categories_list->whereRaw("LOWER(name) LIKE ?", ['%' . strtolower($searchText) . '%']);


        }
        $parent_categories_list = $parent_categories_list->get()->toArray();
        $o_data['categories_list']  = $parent_categories;

        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => convert_all_elements_to_string($o_data)], 200);

    }
    
     public function getParentCategories(Request $request)
    {
        $status = "1";
        $message = "";
        $errors = [];
        $o_data = [];
    
        $validator = Validator::make($request->all(), []);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => "0",
                'message' => "Validation error occurred",
                'errors' => (object) $validator->messages(),
            ], 200);
        }
    
        $activityId = $request->input('activity_id', null);
        $searchText = $request->input('search_text', null);
    
        $parents = Categories::where('deleted', 0)
            ->where('active', 1)
            ->where('parent_id', 0)
            ->when($activityId, fn($q) => $q->where('activity_id', $activityId))
            ->when(!$activityId, fn($q) => $q->whereIn('activity_id', [7, 3]))
            ->when($searchText, fn($q) => 
                $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($searchText) . '%'])
            )
            ->orderBy('sort_order', 'asc')
            ->get()
            ->toArray();
    
        $o_data['categories'] = $parents;
    
        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => (object) $errors,
            'oData' => convert_all_elements_to_string($o_data),
        ], 200);
    }


    // 2. Get subcategories (POST)
    public function getSubCategories(Request $request)
    {
        $status = "1";
        $message = "";
        $errors = [];
        $o_data = [];
    
        $validator = Validator::make($request->all(), [
            'parent_id' => 'required|integer',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => "0",
                'message' => "Validation error occurred",
                'errors' => (object) $validator->messages(),
            ], 200);
        }
    
        $parentId = $request->input('parent_id');
        $activityId = $request->input('activity_id', null);
    
        $subcategories = Categories::where('deleted', 0)
            ->where('active', 1)
            ->where('parent_id', $parentId)
            ->when($activityId, fn($q) => $q->where('activity_id', $activityId))
            ->orderBy('sort_order', 'asc')
            ->get()
            ->toArray();
    
        $o_data['subcategories'] = $subcategories;
    
        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => (object) $errors,
            'oData' => convert_all_elements_to_string($o_data),
        ], 200);
    }


    // 3. Get child categories (POST)
   public function getChildCategories(Request $request)
    {
        $status = "1";
        $message = "";
        $errors = [];
        $o_data = [];
    
        $validator = Validator::make($request->all(), [
            'subcategory_id' => 'required|integer',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => "0",
                'message' => "Validation error occurred",
                'errors' => (object) $validator->messages(),
            ], 200);
        }
    
        $subCategoryId = $request->input('subcategory_id');
        $activityId = $request->input('activity_id', null);
    
        $children = Categories::where('deleted', 0)
            ->where('active', 1)
            ->where('parent_id', $subCategoryId)
            ->when($activityId, fn($q) => $q->where('activity_id', $activityId))
            ->orderBy('sort_order', 'asc')
            ->get()
            ->toArray();
    
        $o_data['children'] = $children;
    
        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => (object) $errors,
            'oData' => convert_all_elements_to_string($o_data),
        ], 200);
    }

    public function getAllCategories(Request $request)
    {
        $status = (string) 1;
        $message = "";
        $o_data = [];
        $errors = [];

        $validator = Validator::make($request->all(), []);

        if ($validator->fails()) {
            $message = "Validation error occurred";
            $errors = $validator->messages();
            return response()->json([
                'status' => (string) 0,
                'message' => $message,
                'errors' => (object) $errors,
            ], 200);
        }

        $searchText = $request->input('search_text', null);
        $activityId = $request->input('activity_id', null);

          // Parent categories
        $parentQuery = Categories::where('deleted', 0)
            ->where('active', 1)
            ->where('parent_id', 0)
            ->when($activityId, function ($q) use ($activityId) {
                $q->where('activity_id', $activityId);
            }, function ($q) {
                $q->whereIn('activity_id', [7, 3]);
            })
            ->when($searchText, function ($q) use ($searchText) {
                $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($searchText) . '%']);
            });

        $parent_categories_result = $parentQuery->orderBy('sort_order', 'desc')->get()->toArray();

        // Child categories
        $childQuery = Categories::where('deleted', 0)
            ->where('active', 1)
            ->where('parent_id', '!=', 0)
            ->when($activityId, function ($q) use ($activityId) {
                $q->where('activity_id', $activityId);
            })
            ->when($searchText, function ($q) use ($searchText) {
                $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($searchText) . '%']);
            });

        $child_categories_result = $childQuery->orderBy('sort_order', 'desc')->get()->toArray();

        // Merge parent and child results
        $o_data['categories_list'] = array_merge($parent_categories_result, $child_categories_result);

        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => (object) $errors,
            'oData' => convert_all_elements_to_string($o_data),
        ], 200);
    }


    function recomendedProducts(Request $request){
        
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

        $where['deleted'] = 0;
        $where['product_status'] = 1;
        $where['for_you'] = 1;

        $filter['search_text'] = $request->search_text;
        $filter['vendor_id']   = $request->vendor_id;
        $filter['activity_id'] = $request->activity_id;
        $filter['category_id'] = $request->category_id;
        $filter['category_ids'] = $request->category_ids;
        $filter['start_price'] = $request->start_price;
        $filter['end_price'] = $request->end_price;
        $filter['ratting'] = $request->ratting;
        $filter['cuisines_ids'] = $request->cuisines_ids;
        $limit=5;
        

        $for_you_list = ProductModel::products_list($where, $filter, $limit, $offset)->get();
        $products_for_you = $this->product_inv($for_you_list, $user);
        $for_you_list =  $products_for_you->count() ? convert_all_elements_to_string( $products_for_you) : [];

       
        $o_data['recomended_products'] = $for_you_list;
         
        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => convert_all_elements_to_string($o_data)], 200);
    }

    function index_old(Request $request)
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

        // foreach ($activities as $key => $val) {
        //     unset($activities[$key]->activity_type_image);
        //     unset($activities[$key]->capitalized_name);
        // }
        

        //services 
       // DB::enableQueryLog();



       $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0,'home_page'=>1]);

        if(request()->activity_id){
            $parent_categories->where('activity_id',request()->activity_id);
        }else{
            $parent_categories->whereIn('activity_id',[7,3]);
        }
        $parent_categories_list =  $parent_categories = $parent_categories->get()->toArray();


        $parent_categories_list = Categories::where(['deleted'=>0,'active'=>1,'home_page'=>1])->where('parent_id','!=',0);
        if(request()->activity_id){
            $parent_categories_list->where('activity_id',request()->activity_id);
        }
        $parent_categories_list = $parent_categories_list->get()->toArray();

        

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
        


        $o_data['banner']  = $banner;
       // $o_data['activities']  = $activities;
        $o_data['categories_list']  = $parent_categories;

        $where['deleted'] = 0;
        $where['product_status'] = 1;
        $where['new_arrival'] = 1;

        $filter['search_text'] = $request->search_text;
        $filter['vendor_id']   = $request->vendor_id;
        $filter['activity_id'] = $request->activity_id;
        $filter['category_id'] = $request->category_id;
        $filter['category_ids'] = $request->category_ids;
        $filter['start_price'] = $request->start_price;
        $filter['end_price'] = $request->end_price;
        $filter['ratting'] = $request->ratting;
        $filter['cuisines_ids'] = $request->cuisines_ids;
        $limit=5;

        $new_arrival_list = ProductModel::products_list($where, $filter, $limit, $offset)->get();
        $products_new_arrivals = $this->product_inv($new_arrival_list, $user);
        $new_arrival_list = $products_new_arrivals->count() ? convert_all_elements_to_string($products_new_arrivals) : [];
        
        unset($where['new_arrival']);
        $where['for_you'] = 1;

        $for_you_list = ProductModel::products_list($where, $filter, $limit, $offset)->get();
        $products_for_you = $this->product_inv($for_you_list, $user);
        $for_you_list =  $products_for_you->count() ? convert_all_elements_to_string( $products_for_you) : [];
        
        unset($where['for_you']);
        $where['trending'] = 1;

        $trending_list = ProductModel::products_list($where, $filter, $limit, $offset)->get();
        $products_trending = $this->product_inv($trending_list, $user);
        $trending_list =  $products_trending->count() ? convert_all_elements_to_string($products_trending) : [];


        $recently_viewed_list = [];

        if ($user && !empty($access_token)) {
            
            $recent_ids = RecentlyViewedProduct::where('user_id', $user->id)
                ->orderByDesc('updated_at')
                ->limit(10)
                ->pluck('product_id')
                ->toArray();

            if (!empty($recent_ids)) {
                $params = []; 
                $where = [
                    ['product.product_status', '=', 1],
                    ['product.deleted', '=', 0]
                ];

               
                $products = ProductModel::get_products_list($where, $params, 'product.created_at', 'DESC')
                    ->whereIn('product.id', $recent_ids)
                    ->get();

               
                $products_recently_viewed = $this->product_inv($products, $user);

                
                $recently_viewed_list = $products_recently_viewed->count()
                    ? convert_all_elements_to_string($products_recently_viewed)
                    : [];
            }

            // Add to output
            $o_data['recently_viewed'] = $recently_viewed_list;
        }else{
            $o_data['recently_viewed'] = [];
        }
        

        $following_products = [];

        if ($user) {
            $vendorIds = Likes::where('user_id', $user->id)
                ->whereNotNull('vendor_id')
                ->where('vendor_id', '!=', 0)
                ->pluck('vendor_id')
                ->unique()
                ->toArray();
        
            if (!empty($vendorIds)) {
                $params = [];
                $where = [
                    ['product.product_status', '=', 1],
                    ['product.deleted', '=', 0]
                ];
        
                $products = ProductModel::get_products_list($where, $params, 'product.created_at', 'DESC')
                    ->whereIn('product.product_vender_id', $vendorIds) // ✅ Safe and simple
                    ->get();
        
                $products_following = $this->product_inv($products, $user);
        
                $following_products = $products_following->count()
                    ? convert_all_elements_to_string($products_following)
                    : [];
            }
        
            $o_data['following_products'] = $following_products;
        }
        



        $o_data['new_arrivals'] =$new_arrival_list;
        $o_data['for_you'] = $following_products;
         $o_data['trending_now'] =$trending_list;
         $o_data['emirati_heritage'] = $for_you_list;

        return response()->json(['status' => $status, 'message' => $message, 'errors' => (object) $errors, 'oData' => convert_all_elements_to_string($o_data)], 200);
    }

    public function index(Request $request)
    {
        $status = (string) 1;
        $message = "";
        $errors = [];
        $o_data = [];

        $access_token = $request->access_token;
        $user = User::where('user_access_token', $access_token)->first();

        $limit = $request->limit ?? 10;
        $offset = isset($request->page) ? ($request->page - 1) * $limit : 0;
        $search_key = $request->search_text ?? '';
        
        $where = [];
        $params = [];
        $filter['search_text'] = $request->search_text;
        $filter['emirate_id']  = $request->emirate_id;
        $filter['city_id']     = $request->city_id;


        //banner 
        $type = [1,2,4];
        $activity = [0,7,6];
        $banner  = BannerModel::where(['active' => 1,'banner_type' => 1])->whereIn('type',$type)->whereIn('activity',$activity)->get();
        foreach ($banner as $key => $val) {
           // $banner[$key]->banner_image = url(config('global.upload_path') . config('global.banner_image_upload_dir') . $val->banner_image);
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



       $parent_categories = Categories::where(['deleted'=>0,'active'=>1,'parent_id'=>0,'home_page'=>1]);

        if(request()->activity_id){
            $parent_categories->where('activity_id',request()->activity_id);
        }else{
            $parent_categories->whereIn('activity_id',[7,3]);
        }
        $parent_categories_list =  $parent_categories = $parent_categories->get()->toArray();


        $parent_categories_list = Categories::where(['deleted'=>0,'active'=>1,'home_page'=>1])->where('parent_id','!=',0);
        if(request()->activity_id){
            $parent_categories_list->where('activity_id',request()->activity_id);
        }
        $parent_categories_list = $parent_categories_list->get()->toArray();
         $o_data['slider']  = $banner;
         // $o_data['activities']  = $activities;
        $o_data['categories_list']  = $parent_categories;
        
         $recently_viewed_list = [];

        if ($user && !empty($access_token)) {
            

            // Step 1: Get recently viewed records with timestamps
            $recent_views = RecentlyViewedProduct::where('user_id', $user->id)
                ->whereNotNull('product_id')
                ->orderBy('id', 'DESC')
                ->limit(6)
                ->get();

            // Step 2: Extract product_ids in correct order
            $recent_ids = $recent_views->pluck('product_id')->toArray();

            if (!empty($recent_ids)) {
                $params = [];
                $where = [
                    ['product.product_status', '=', 1],
                    ['product.deleted', '=', 0]
                ];

                // Step 3: Get products from DB
                $products = ProductModel::get_products_list($where, $params, 'product.created_at', 'DESC')
                    ->whereIn('product.id', $recent_ids)
                    ->get();

                // Step 4: Ensure order matches recent view
                $products = collect($recent_ids)->map(function ($id) use ($products) {
                    return $products->firstWhere('id', $id);
                })->filter()->values();

                // Step 5: Format response
                $products_recently_viewed = $this->product_inv($products, $user);

                $recently_viewed_list = $products_recently_viewed->count()
                    ? convert_all_elements_to_string($products_recently_viewed)
                    : [];
            }

            // Output result
            $o_data['recently_viewed'] = $recently_viewed_list ?? [];
        }

       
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
                case 'banner':
                     $bannerIds = $this->ensureArray($section->banner_ids);
                    $items = WebBannerModel::whereIn('id', $bannerIds)->get();

                    $sectionData['items'] = $items->map(function ($item) {
                        $data = convert_all_elements_to_string($item);
                        $data['type'] = $item->applies_to ?? "";
                        $data['category_id'] = $item->category_id ?? "";
                        $data['product_id'] = $item->product_id ?? "";
                        return $data;
                    })->toArray();
                    break;

                case 'slider':
                    $sliderIds = $this->ensureArray($section->slider_ids);
                    $items = BannerModel::whereIn('id', $sliderIds)
                        ->get();

                    $sectionData['items'] = $items->isNotEmpty() ? convert_all_elements_to_string($items) : [];
                    break;

                case 'product':
                $productIds = $this->ensureArray($section->product_ids);
                $params = ['search_key' => $search_key];

                $where = [
                    ['product.product_status', '=', 1],
                    ['product.deleted', '=', 0],
                ];

                $productQuery = ProductModel::get_products_list($where, $params, 'product.id', 'desc')
                    ->whereIn('product.id', $productIds);

                $products = $productQuery->limit($limit)->offset($offset)->get();
                $products = $this->product_inv($products, $user);

                $sectionData['items'] = !empty($products->toArray()) ? convert_all_elements_to_string($products) : [];
                break;


                case 'category':

                    //$categoryIds = $this->ensureArray($section->category_id);
                    $categoryIds = is_array($section->category_id) ? $section->category_id : [$section->category_id];

                    $categoryQuery = Categories::where('deleted', 0)->whereIn('id', $categoryIds);

                    if (!empty($search_key)) {
                        $categoryQuery->where('name', 'ILIKE', '%' . $search_key . '%');
                    }

                    $categories = $categoryQuery->get();
                    $categoryData = [];

                    foreach ($categories as $cat) {
                        $catEntry = [
                            'category_data' => convert_all_elements_to_string($cat),
                            'products' => [],
                        ];

                        if (!empty($section->product_ids)) {
                            $productIds = $this->ensureArray($section->product_ids);
                            $params = ['search_key' => $search_key];
                            $productQuery = ProductModel::get_products_list(
                                ['product.id' => $productIds],
                                $params,
                                'product.id',
                                'desc'
                            );

                            $products = $productQuery->limit($limit)->offset($offset)->get();
                            $products = $this->product_inv($products, $user);

                            $catEntry['products'] = !empty($products->toArray()) ? convert_all_elements_to_string($products) : [];
                        }

                        $categoryData[] = $catEntry;
                    }

                    $sectionData['items'] = !empty($categoryData) ? $categoryData : [];
                    break;

                case 'category_section':
                    $categorySectionIds = $this->ensureArray($section->category_section_ids);
                    $items = Categories::whereIn('id', $categorySectionIds)
                        ->where(['deleted' => 0, 'active' => 1]);

                    if (!empty($search_key)) {
                        $items->where('name', 'ILIKE', '%' . $search_key . '%');
                    }

                    $items = $items->get();
                    $sectionData['items'] = $items->isNotEmpty() ? convert_all_elements_to_string($items) : [];
                    break;
                    case 'recently_view':

                    if ($user && !empty($access_token)) {
                        $recent_ids = RecentlyViewedProduct::where('user_id', $user->id)
                            ->orderByDesc('updated_at')
                            ->limit(6)
                            ->pluck('product_id')
                            ->toArray();

                        if (!empty($recent_ids)) {
                            $params = [];
                            $where = [
                                ['product.product_status', '=', 1],
                                ['product.deleted', '=', 0]
                            ];

                            $products = ProductModel::get_products_list($where, $params, 'product.created_at', 'DESC')
                                ->whereIn('product.id', $recent_ids)
                                ->get();

                            $products_recently_viewed = $this->product_inv($products, $user);

                            $sectionData['items'] = $products_recently_viewed->count()
                                ? convert_all_elements_to_string($products_recently_viewed)
                                : [];
                        }
                    }
                    break;
                    
                     case 'brand': 
                        $brandIds = $this->ensureArray($section->brand_ids);
                
                        $brandsQuery = BrandModel::where('deleted', 0)->whereIn('id', $brandIds);
                
                        if (!empty($search_key)) {
                            $brandsQuery->where('name', 'ILIKE', '%' . $search_key . '%');
                        }
                
                        $brands = $brandsQuery->get();
                
                        $sectionData['items'] = $brands->isNotEmpty() ? convert_all_elements_to_string($brands) : [];
                
                        
                        break;


                default:
                    $sectionData['items'] = [];
                    break;
            }

            $homeContent[] = $sectionData;
        }


        // Contact Us Details
        $contact = \App\Models\ContactUsSetting::first();
        $contactData = [];
        if ($contact) {
            $contactData = [
                'transport_website_link' => $contact->transport_website_link,
                'mobile' => $contact->mobile,
                'email' => $contact->email,
                'twitter' => $contact->twitter,
                'instagram' => $contact->instagram,
                'facebook' => $contact->facebook,
                'youtube' => $contact->youtube,
                'linkedin' => $contact->linkedin,
            ];
        }

        $o_data['home_sections'] = $homeContent;
        $o_data['contact_us'] = convert_all_elements_to_string($contactData);

        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => (object) $errors,
            'oData' => convert_all_elements_to_string($o_data)
        ], 200);
    }

    public function homeSectionDetail(Request $request)
    {
        $status = "1";
        $message = "";
        $errors = [];
        $o_data = [];

        $home_management_id = $request->home_management_id;

        if (empty($home_management_id)) {
            return response()->json([
                'status' => "0",
                'message' => "home_management_id is required.",
                'errors' => (object) [],
                'oData' => (object) []
            ], 400);
        }

        $access_token = $request->access_token;
        $user = User::where('user_access_token', $access_token)->first();

        $limit = $request->limit ?? 10;
        $offset = isset($request->page) ? ($request->page - 1) * $limit : 0;
        $search_key = $request->search_text ?? '';

        $section = HomeManagementModel::where('id', $home_management_id)->where('active', 1)->first();

        if (!$section) {
            return response()->json([
                'status' => "0",
                'message' => "Home management section not found.",
                'errors' => (object) [],
                'oData' => (object) []
            ], 404);
        }

        $sectionData = [
            'name' => $section->name,
            'type' => $section->type,
            'home_management_id' =>$section->id,
            'items' => [],
        ];

        switch ($section->type) {
            case 'banner':
                $bannerIds = $this->ensureArray($section->banner_ids);
                $items = WebBannerModel::whereIn('id', $bannerIds)->get();
                $sectionData['items'] = $items->isNotEmpty() ? convert_all_elements_to_string($items) : [];
                break;

            case 'slider':
                $sliderIds = $this->ensureArray($section->slider_ids);
                $items = BannerModel::whereIn('id', $sliderIds)->get();
                $sectionData['items'] = $items->isNotEmpty() ? convert_all_elements_to_string($items) : [];
                break;

            case 'product':
            $productIds = $this->ensureArray($section->product_ids);
            $params = ['search_key' => $search_key];

            $where = [
                ['product.product_status', '=', 1],
                ['product.deleted', '=', 0],
            ];

            $productQuery = ProductModel::get_products_list($where, $params, 'product.id', 'desc')
                ->whereIn('product.id', $productIds);

            $products = $productQuery->limit($limit)->offset($offset)->get();
            $products = $this->product_inv($products, $user);

            $sectionData['items'] = !empty($products->toArray()) ? convert_all_elements_to_string($products) : [];
            break;


            case 'category':
                $categoryIds = is_array($section->category_id) ? $section->category_id : [$section->category_id];

                $categoryQuery = Categories::where('deleted', 0)->whereIn('id', $categoryIds);

                if (!empty($search_key)) {
                    $categoryQuery->where('name', 'ILIKE', '%' . $search_key . '%');
                }

                $categories = $categoryQuery->get();
                $categoryData = [];

                foreach ($categories as $cat) {
                    $catEntry = [
                        'category_data' => convert_all_elements_to_string($cat),
                        'products' => [],
                    ];

                    if (!empty($section->product_ids)) {
                        $productIds = $this->ensureArray($section->product_ids);
                        $params = ['search_key' => $search_key];
                        $productQuery = ProductModel::get_products_list(
                            ['product.id' => $productIds],
                            $params,
                            'product.id',
                            'desc'
                        );

                        $products = $productQuery->limit($limit)->offset($offset)->get();
                        $products = $this->product_inv($products, $user);

                        $catEntry['products'] = !empty($products->toArray()) ? convert_all_elements_to_string($products) : [];
                    }

                    $categoryData[] = $catEntry;
                }

                $sectionData['items'] = !empty($categoryData) ? $categoryData : [];
                break;

            case 'category_section':
                $categorySectionIds = $this->ensureArray($section->category_section_ids);
                $items = Categories::whereIn('id', $categorySectionIds)
                    ->where(['deleted' => 0, 'active' => 1]);

                if (!empty($search_key)) {
                    $items->where('name', 'ILIKE', '%' . $search_key . '%');
                }

                $items = $items->get();
                $sectionData['items'] = $items->isNotEmpty() ? convert_all_elements_to_string($items) : [];
                break;
                   case 'brand': 
                        $brandIds = $this->ensureArray($section->brand_ids);
                
                        $brandsQuery = BrandModel::where('deleted', 0)->whereIn('id', $brandIds);
                
                        if (!empty($search_key)) {
                            $brandsQuery->where('name', 'ILIKE', '%' . $search_key . '%');
                        }
                
                        $brands = $brandsQuery->get();
                
                        $sectionData['items'] = $brands->isNotEmpty() ? convert_all_elements_to_string($brands) : [];
                
                        
                        break;

            default:
                $sectionData['items'] = [];
                break;
        }

        $o_data['home_section'] = $sectionData;

        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => (object) $errors,
            'oData' => convert_all_elements_to_string($o_data)
        ], 200);
    }





    private function ensureArray($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        return is_array($value) ? $value : [];
    }







    public function homeDecor(Request $request)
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
        $limit = $request->limit ?? 10;
        $offset = isset($request->page) ? ($request->page - 1) * $limit : 0;

        $where = [
            'deleted' => 0,
            'product_status' => 1,
            'home_decor' => 1
        ];

        $filter = [
            'search_text' => $request->search_text,
            'vendor_id' => $request->vendor_id,
            'activity_id' => $request->activity_id,
            'category_id' => $request->category_id,
            'category_ids' => $request->category_ids,
            'start_price' => $request->start_price,
            'end_price' => $request->end_price,
            'ratting' => $request->ratting,
            'cuisines_ids' => $request->cuisines_ids
        ];

        $products_list = ProductModel::products_list($where, $filter, $limit, $offset)->get();
        
        if(!empty($products_list)){
            foreach($products_list as $list){

                $exiting_store = Stores::where(['vendor_id' => $list->product_vender_id])->first(); 
                $list->vendor_logo = isset($exiting_store->logo)?$exiting_store->logo:'';
            }
            
        }
        $products = $this->product_inv($products_list, $user);
        $o_data['home_decor'] = $products->count() ? convert_all_elements_to_string($products) : [];

        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => (object) $errors,
            'oData' => convert_all_elements_to_string($o_data)
        ], 200);
    }

    public function fashion(Request $request)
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
        $limit = $request->limit ?? 10;
        $offset = isset($request->page) ? ($request->page - 1) * $limit : 0;

        $where = [
            'deleted' => 0,
            'product_status' => 1,
            'fashion' => 1
        ];

        $filter = [
            'search_text' => $request->search_text,
            'vendor_id' => $request->vendor_id,
            'activity_id' => $request->activity_id,
            'category_id' => $request->category_id,
            'category_ids' => $request->category_ids,
            'start_price' => $request->start_price,
            'end_price' => $request->end_price,
            'ratting' => $request->ratting,
            'cuisines_ids' => $request->cuisines_ids
        ];

        $products_list = ProductModel::products_list($where, $filter, $limit, $offset)->get();
        if(!empty($products_list)){
            foreach($products_list as $list){

                $exiting_store = Stores::where(['vendor_id' => $list->product_vender_id])->first(); 
                $list->vendor_logo = isset($exiting_store->logo)?$exiting_store->logo:'';
            }
            
        }
        $products = $this->product_inv($products_list, $user);
        $o_data['fashion'] = $products->count() ? convert_all_elements_to_string($products) : [];

        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => (object) $errors,
            'oData' => convert_all_elements_to_string($o_data)
        ], 200);
    }

    public function trendingNow(Request $request)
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
        $limit = $request->limit ?? 10;
        $offset = isset($request->page) ? ($request->page - 1) * $limit : 0;

        $where = [
            'deleted' => 0,
            'product_status' => 1,
            'trending' => 1
        ];

        $filter = [
            'search_text' => $request->search_text,
            'vendor_id' => $request->vendor_id,
            'activity_id' => $request->activity_id,
            'category_id' => $request->category_id,
            'category_ids' => $request->category_ids,
            'start_price' => $request->start_price,
            'end_price' => $request->end_price,
            'ratting' => $request->ratting,
            'cuisines_ids' => $request->cuisines_ids
        ];

        $products_list = ProductModel::products_list($where, $filter, $limit, $offset)->get();
        if(!empty($products_list)){
            foreach($products_list as $list){

                $exiting_store = Stores::where(['vendor_id' => $list->product_vender_id])->first(); 
                $list->vendor_logo = isset($exiting_store->logo)?$exiting_store->logo:'';
            }
            
        }
        $products = $this->product_inv($products_list, $user);
        $o_data['trending_now'] = $products->count() ? convert_all_elements_to_string($products) : [];

        return response()->json([
            'status' => $status,
            'message' => $message,
            'errors' => (object) $errors,
            'oData' => convert_all_elements_to_string($o_data)
        ], 200);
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
                    
                   // $det->sale_price = $salePrice;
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
}