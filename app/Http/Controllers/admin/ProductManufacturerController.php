<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProductManufacturer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;

class ProductManufacturerController extends Controller
{
    public function index()
    {
        $page_heading = "Product Manufacturer";
        $manufacturers = ProductManufacturer::where(['deleted' => 0])
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.product_manufacturer.list', compact('page_heading', 'manufacturers'));
    }

    public function create()
    {
        $page_heading = "Product Manufacturer";
        $mode = "create";
        $id = "";
        $name = "";
        $name_ar = "";
        $description = "";
        $active = "1";
        $sort_order = "";

        return view("admin.product_manufacturer.create", compact(
            'page_heading',
            'mode',
            'id',
            'name',
            'name_ar',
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
            'name_ar' => 'required',
        ]);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $check_exist = ProductManufacturer::where(['deleted' => 0, 'name' => $request->name])
                ->where('id', '!=', $request->id)
                ->get()
                ->toArray();

            if (empty($check_exist)) {
                $ins = [
                    'name' => $request->name,
                    'name_ar' => $request->name_ar,
                    'description' => $request->description,
                    'active' => $request->active,
                    'sort_order' => $request->sort_order ?? 0,
                    'updated_at' => gmdate('Y-m-d H:i:s'),
                    'updated_uid' => session("user_id"),
                ];

                if ($request->id != "") {
                    $manufacturer = ProductManufacturer::find($request->id);
                    $manufacturer->update($ins);
                    $status = "1";
                    $message = "Product Manufacturer updated successfully";
                } else {
                    $ins['created_uid'] = session("user_id");
                    $ins['created_at'] = gmdate('Y-m-d H:i:s');
                    ProductManufacturer::create($ins);
                    $status = "1";
                    $message = "Product Manufacturer added successfully";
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
        $manufacturer = ProductManufacturer::find($id);
        if ($manufacturer) {
            $page_heading = "Product Manufacturer";
            $mode = "edit";
            $id = $manufacturer->id;
            $name = $manufacturer->name;
            $name_ar = $manufacturer->name_ar ?? '';
            $description = $manufacturer->description;
            $active = $manufacturer->active;
            $sort_order = $manufacturer->sort_order;

            return view("admin.product_manufacturer.create", compact(
                'page_heading',
                'mode',
                'id',
                'name',
                'name_ar',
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
        $manufacturer = ProductManufacturer::find($id);

        if ($manufacturer) {
            $manufacturer->deleted = 1;
            $manufacturer->active = 0;
            $manufacturer->updated_at = gmdate('Y-m-d H:i:s');
            $manufacturer->updated_uid = session("user_id");
            $manufacturer->save();
            $status = "1";
            $message = "Product Manufacturer removed successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        echo json_encode(['status' => $status, 'message' => $message, 'o_data' => $o_data]);
    }

    public function change_status(Request $request)
    {
        $status = "0";
        $message = "";

        if (ProductManufacturer::where('id', $request->id)->update(['active' => $request->status])) {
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
            $sorted = ProductManufacturer::sort_item($items);

            if ($sorted) {
                $status = 1;
            }

            echo json_encode(['status' => $status, 'message' => $message]);
        } else {
            $page_heading = "Sort Product Manufacturer";
            $list = ProductManufacturer::where(['deleted' => 0])->orderBy('sort_order', 'asc')->get();

            return view("admin.sort", compact('page_heading', 'list'));
        }
    }
}
