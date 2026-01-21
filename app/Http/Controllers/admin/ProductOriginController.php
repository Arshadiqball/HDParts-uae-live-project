<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProductOrigin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;

class ProductOriginController extends Controller
{
    public function index()
    {
        $page_heading = "Product Origins";
        $origins = ProductOrigin::where(['deleted' => 0])
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.product_origin.list', compact('page_heading', 'origins'));
    }

    public function create()
    {
        $page_heading = "Product Origin";
        $mode = "create";
        $id = "";
        $name = "";
        $name_arabic = "";
        $description = "";
        $active = "1";
        $sort_order = "";

        return view("admin.product_origin.create", compact(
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
            $check_exist = ProductOrigin::where(['deleted' => 0, 'name' => $request->name])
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
                    $origin = ProductOrigin::find($request->id);
                    $origin->update($ins);
                    $status = "1";
                    $message = "Product Origin updated successfully";
                } else {
                    $ins['created_uid'] = session("user_id");
                    $ins['created_at'] = gmdate('Y-m-d H:i:s');
                    ProductOrigin::create($ins);
                    $status = "1";
                    $message = "Product Origin added successfully";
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
        $origin = ProductOrigin::find($id);
        if ($origin) {
            $page_heading = "Product Origin";
            $mode = "edit";
            $id = $origin->id;
            $name = $origin->name;
            $name_arabic = $origin->name_arabic;
            $description = $origin->description;
            $active = $origin->active;
            $sort_order = $origin->sort_order;

            return view("admin.product_origin.create", compact(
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
        $origin = ProductOrigin::find($id);

        if ($origin) {
            $origin->deleted = 1;
            $origin->active = 0;
            $origin->updated_at = gmdate('Y-m-d H:i:s');
            $origin->updated_uid = session("user_id");
            $origin->save();
            $status = "1";
            $message = "Product Origin removed successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        echo json_encode(['status' => $status, 'message' => $message, 'o_data' => $o_data]);
    }

    public function change_status(Request $request)
    {
        $status = "0";
        $message = "";

        if (ProductOrigin::where('id', $request->id)->update(['active' => $request->status])) {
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
            $sorted = ProductOrigin::sort_item($items);

            if ($sorted) {
                $status = 1;
            }

            echo json_encode(['status' => $status, 'message' => $message]);
        } else {
            $page_heading = "Sort Product Origins";
            $list = ProductOrigin::where(['deleted' => 0])->orderBy('sort_order', 'asc')->get();

            return view("admin.sort", compact('page_heading', 'list'));
        }
    }
}
