<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProductMeasurement;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;

class ProductMeasurementController extends Controller
{
    public function index()
    {
        $page_heading = "Product Measurements";
        
        $measurements = ProductMeasurement::where(['deleted' => 0])
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.product_measurement.list', compact('page_heading', 'measurements'));
    }

    public function create()
    {
        $page_heading = "Product Measurement";
        $mode = "create";
        $id = "";
        $name = "";
        $name_arabic = "";
        $description = "";
        $active = "1";
        $sort_order = "";

        return view("admin.product_measurement.create", compact(
            'page_heading',
            'mode',
            'id',
            'name',
            'name_arabic',
            'description',
            'active',
            'sort_order'
        ));
    }

    public function store(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'name_arabic' => 'required',
        ]);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $check_exist = ProductMeasurement::where(['deleted' => 0, 'name' => $request->name])
                ->where('id', '!=', $request->id)
                ->get()
                ->toArray();

            if (empty($check_exist)) {
                $ins = [
                    'name' => $request->name,
                    'name_arabic' => $request->name_arabic,
                    'description' => $request->description,
                    'active' => $request->active,
                    'sort_order' => $request->sort_order ?? 0,
                    'updated_at' => gmdate('Y-m-d H:i:s'),
                    'updated_uid' => session("user_id"),
                ];

                if ($request->id != "") {
                    $measurement = ProductMeasurement::find($request->id);
                    $measurement->update($ins);
                    $status = "1";
                    $message = "Product Measurement updated successfully";
                } else {
                    $ins['created_uid'] = session("user_id");
                    $ins['created_at'] = gmdate('Y-m-d H:i:s');
                    ProductMeasurement::create($ins);
                    $status = "1";
                    $message = "Product Measurement added successfully";
                }
            } else {
                $status = "0";
                $message = "Name should be unique";
                $errors['name'] = $request->name . " already added";
            }
        }

        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);
    }

    public function edit($id)
    {
        $measurement = ProductMeasurement::find($id);
        if ($measurement) {
            $page_heading = "Product Measurement";
            $mode = "edit";
            $id = $measurement->id;
            $name = $measurement->name;
             $name_arabic =  $measurement->name_arabic;
            $description = $measurement->description;
            $active = $measurement->active;
            $sort_order = $measurement->sort_order;

            return view("admin.product_measurement.create", compact(
                'page_heading',
                'mode',
                'id',
                'name',
                'name_arabic',
                'description',
                'active',
                'sort_order'
            ));
        } else {
            abort(404);
        }
    }

    public function destroy($id)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $measurement = ProductMeasurement::find($id);

        if ($measurement) {
            $measurement->deleted = 1;
            $measurement->active = 0;
            $measurement->updated_at = gmdate('Y-m-d H:i:s');
            $measurement->updated_uid = session("user_id");
            $measurement->save();
            $status = "1";
            $message = "Product Measurement removed successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        echo json_encode(['status' => $status, 'message' => $message, 'o_data' => $o_data]);
    }

    public function change_status(Request $request)
    {
        $status = "0";
        $message = "";

        if (ProductMeasurement::where('id', $request->id)->update(['active' => $request->status])) {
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
            $sorted = ProductMeasurement::sort_item($items);

            if ($sorted) {
                $status = 1;
            }

            echo json_encode(['status' => $status, 'message' => $message]);
        } else {
            $page_heading = "Sort Product Measurements";
            $list = ProductMeasurement::where(['deleted' => 0])->orderBy('sort_order', 'asc')->get();

            return view("admin.sort", compact('page_heading', 'list'));
        }
    }
}
