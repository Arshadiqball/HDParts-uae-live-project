<?php

namespace App\Http\Controllers\Admin;

use App\Models\BrandModel;
use App\Models\BrandModels;
use App\Models\ModelOptions;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IndustryTypes;
use App\Models\ActivityType;
use App\Models\AccountType;
use App\Models\Common;
use Validator;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $page_heading = "Brand";
        $datamain = BrandModel::select('brands.*','brands.name as name')
        ->selectRaw('(SELECT COUNT(*) FROM brand_models WHERE brand_models.brand_id = brands.id AND brand_models.deleted = 0) as models_count')
        ->where(['brands.deleted' => 0])
        ->get();

        return view('admin.brand.list', compact('page_heading'), ['brands' => $datamain]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_heading = "Brand";
        $mode = "create";
        $id = "";
        $name = "";
        $name_ar = "";
        $slug = "";
        $logo = "";
        // $industry_type = "";
        $image = "";
        $active = "1";
        $banner_image = "";
        $category = [];
        $activity_id = "";

        $industry   = IndustryTypes::where(['deleted' => 0])->get();
        $activity_types = ActivityType::select('id','name as activity_name')->where(['deleted' => 0, 'account_id' => AccountType::COMMERCIAL_CENTER])->get();
        return view("admin.brand.create", compact('page_heading', 'mode','name_ar', 'id', 'name', 'slug', 'logo', 'image', 'active', 'banner_image','industry','activity_types','activity_id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $redirectUrl = '';

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'name_ar' => 'required',
            'slug' => 'required',
        ]);
        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $input = $request->all();
            $check_exist = BrandModel::where(['deleted' => 0, 'name' => $request->name])->where('id', '!=', $request->id)->get()->toArray();
            if (empty($check_exist)) {
                $ins = [
                    'name' => $request->name,
                    'name_ar' => $request->name_ar,
                    'slug' => $request->slug,
                    'updated_at' => gmdate('Y-m-d H:i:s'),
                    // 'industry_type' => $request->industry_type ?? 0,
                    'active' => $request->active,
                    'activity_id' => $request->activity_id,
                ];

                if($request->file("logo")){
                    $response = image_upload($request,'brand','logo');
                    if($response['status']){
                        $ins['logo'] = $response['link'];
                    }
                }
                if($request->file("banner_image")){
                    $response = image_upload($request,'brand','banner_image');
                    if($response['status']){
                        $ins['banner_image'] = $response['link'];
                    }
                }
                if ($request->id != "") {
                    $brand = BrandModel::find($request->id);
                    $brand->update($ins);
                    $status = "1";
                    $message = "Brand updated succesfully";
                } else {
                    $ins['created_at'] = gmdate('Y-m-d H:i:s');
                    BrandModel::create($ins);
                    $status = "1";
                    $message = "Brand added successfully";
                }
            } else {
                $status = "0";
                $message = "Name should be unique";
                $errors['name'] = $request->name . " already added";
            }

        }
        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $datamain = BrandModel::find($id);
        if ($datamain) {
            $page_heading = "Brand ";
            $mode = "edit";
            $id = $datamain->id;
            $name = $datamain->name;
            $name_ar = $datamain->name_ar;
            $slug = $datamain->slug;
            $logo = $datamain->logo; // Accessor returns full URL
            // $industry_type = $datamain->industry_type;
            $image = $datamain->image;
            $active = $datamain->active;
            $banner_image = $datamain->banner_image;
            $activity_id = $datamain->activity_id;
            $industry   = IndustryTypes::where(['deleted' => 0])->get();
            $activity_types = ActivityType::select('id','name as activity_name')->where(['deleted' => 0, 'account_id' => AccountType::COMMERCIAL_CENTER])->get();
            return view("admin.brand.create", compact('page_heading', 'datamain','name_ar', 'mode', 'id', 'name', 'slug', 'logo', 'image', 'active', 'banner_image','industry','activity_types','activity_id'));
        } else {
            abort(404);
        }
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
        $status = "0";
        $message = "";
        $o_data = [];
        $brand = BrandModel::find($id);
        if ($brand) {
            $brand->deleted = 1;
            $brand->active = 0;
            $brand->updated_at = gmdate('Y-m-d H:i:s');
            //$brand->updated_uid = session("user_id");
            $brand->save();
            $status = "1";
            $message = "Brand removed successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        echo json_encode(['status' => $status, 'message' => $message, 'o_data' => $o_data]);

    }
    public function change_status(Request $request)
    {
        $status = "0";
        $message = "";
        if (BrandModel::where('id', $request->id)->update(['active' => $request->status])) {
            $status = "1";
            $msg = "Successfully activated";
            if (!$request->status) {
                $msg = "Successfully deactivated";
            }
            $message = $msg;
        } else {
            $message = "Something went wrong";
        }
        echo json_encode(['status' => $status, 'message' => $message]);
    }
    public function sort(Request $request)
    {
        if ($request->ajax()) {
            $status = 0;
            $message = '';

            $items = $request->items;
            $items = explode(",", $items);
            $sorted = BrandModel::sort_item($items);
            if ($sorted) {
                $status = 1;
            }

            echo json_encode(['status' => $status, 'message' => $message]);

        } else {
            $page_heading = "Sort Brands";

            $list = BrandModel::where(['deleted' => 0])->get();

            return view("admin.sort", compact('page_heading', 'list'));
        }
    }

    // Brand Models Management
    public function brand_models($id)
    {
        $page_heading = "Brand Models";
        $brand = BrandModel::find($id);

        if($brand){
            $datamain = $brand->toArray();
        }else{
            abort(404);
        }

        $list = BrandModels::get_data($id);

        return view("admin.brand.brand_models", compact('page_heading', 'list', 'datamain'));
    }

    public function save_brand_model(Request $request)
    {
        $status  = "0";
        $message = "";
        $errors  = [];

        $rules = [
            'brand_id' => 'required',
            'model_name' => 'required',
            'model_name_arabic' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules, [
            'brand_id.required' => 'Brand ID required',
            'model_name.required' => 'Model Name required',
            'model_name_arabic.required' => 'Model Name (Arabic) required',
        ]);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            // Check if model already exists
            if(empty($request->model_id)) {
                $check = BrandModels::where([
                    'model_name' => $request->model_name,
                    'brand_id' => $request->brand_id,
                    'deleted' => 0
                ])->get();
            } else {
                $check = BrandModels::where([
                    'model_name' => $request->model_name,
                    'brand_id' => $request->brand_id,
                    'deleted' => 0
                ])->where('model_id', '!=', $request->model_id)->get();
            }

            if($check->count() > 0) {
                $alert = [
                    'model_name' => 'Model already exists for this brand!'
                ];
                $status = "0";
                $message = "Validation error occured";
                $errors = $alert;
            } else {
                $i_data = [
                    'model_id' => (int)$request->model_id,
                    'brand_id' => (int)$request->brand_id,
                    'model_name' => (string)$request->model_name,
                    'model_name_arabic' => (string)($request->model_name_arabic ?? ''),
                ];
                $status = BrandModels::saveData($i_data);
                if($status) {
                    $message = "Brand model saved successfully";
                }
            }
        }
        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);
    }

    public function edit_brand_model($id = "")
    {
        $details = BrandModels::find($id);
        if($details) {
            echo json_encode([$details->toArray()]);
        } else {
            echo json_encode([]);
        }
    }

    public function delete_brand_model($id = '')
    {
        $model = BrandModels::find($id);
        if($model) {
            $model->deleted = 1;
            $model->save();
            $status = "1";
            $message = "Brand model removed successfully";
        } else {
            $status = "0";
            $message = "Model not found";
        }
        echo json_encode(['status' => $status, 'message' => $message]);
    }

    // Model Options Management
    public function model_options($id)
    {
        $page_heading = "Model Options";
        $model = BrandModels::select('brand_models.*', 'brands.name as brand_name')
            ->leftJoin('brands', 'brands.id', '=', 'brand_models.brand_id')
            ->where('brand_models.model_id', $id)
            ->first();

        if($model){
            $datamain = $model->toArray();
        }else{
            abort(404);
        }

        $list = ModelOptions::get_data($id);

        return view("admin.brand.model_options", compact('page_heading', 'list', 'datamain'));
    }

    public function save_model_option(Request $request)
    {
        $status  = "0";
        $message = "";
        $errors  = [];

        $rules = [
            'model_id' => 'required',
            'option_name' => 'required',
            'option_name_ar' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules, [
            'model_id.required' => 'Model ID required',
            'option_name.required' => 'Option Name required',
            'option_name_ar.required' => 'Option Name (Arabic) required',
        ]);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            // Check if option already exists
            if(empty($request->option_id)) {
                $check = ModelOptions::where([
                    'option_name' => $request->option_name,
                    'model_id' => $request->model_id,
                    'deleted' => 0
                ])->get();
            } else {
                $check = ModelOptions::where([
                    'option_name' => $request->option_name,
                    'model_id' => $request->model_id,
                    'deleted' => 0
                ])->where('option_id', '!=', $request->option_id)->get();
            }

            if($check->count() > 0) {
                $alert = [
                    'option_name' => 'Option already exists for this model!'
                ];
                $status = "0";
                $message = "Validation error occured";
                $errors = $alert;
            } else {
                $i_data = [
                    'option_id' => (int)$request->option_id,
                    'model_id' => (int)$request->model_id,
                    'option_name' => (string)$request->option_name,
                    'option_name_ar' => (string)($request->option_name_ar ?? ''),
                    'start_year' => (string)($request->start_year ?? ''),
                    'end_year' => (string)($request->end_year ?? ''),
                ];
                $status = ModelOptions::saveData($i_data);
                if($status) {
                    $message = "Model option saved successfully";
                }
            }
        }
        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);
    }

    public function edit_model_option($id = "")
    {
        $details = ModelOptions::find($id);
        if($details) {
            echo json_encode([$details->toArray()]);
        } else {
            echo json_encode([]);
        }
    }

    public function delete_model_option($id = '')
    {
        $option = ModelOptions::find($id);
        if($option) {
            $option->deleted = 1;
            $option->save();
            $status = "1";
            $message = "Model option removed successfully";
        } else {
            $status = "0";
            $message = "Option not found";
        }
        echo json_encode(['status' => $status, 'message' => $message]);
    }

    // API endpoint to get brand models for product create page
    public function get_brand_models(Request $request)
    {
        $brand_id = $request->brand_id;
        $models = BrandModels::where(['brand_id' => $brand_id, 'deleted' => 0])
            ->orderBy('model_name', 'asc')
            ->get(['model_id as id', 'model_name as name', 'model_name_arabic as name_ar'])
            ->toArray();

        return response()->json([
            'status' => '1',
            'models' => $models
        ]);
    }

    // API endpoint to get model options for product create page
    public function get_model_options(Request $request)
    {
        $model_id = $request->model_id;
        $options = ModelOptions::where(['model_id' => $model_id, 'deleted' => 0])
            ->orderBy('option_name', 'asc')
            ->get(['option_id as id', 'option_name as name', 'option_name_ar as name_ar', 'start_year', 'end_year'])
            ->toArray();

        return response()->json([
            'status' => '1',
            'options' => $options
        ]);
    }
}
