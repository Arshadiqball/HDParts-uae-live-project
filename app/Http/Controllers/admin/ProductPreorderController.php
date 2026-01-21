<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProductPreorder;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;

class ProductPreorderController extends Controller
{
    public function index()
    {
        $page_heading = "Product Preorders";
        $preorders = ProductPreorder::where(['deleted' => 0])
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.product_preorder.list', compact('page_heading', 'preorders'));
    }

    public function create()
    {
        $page_heading = "Product Preorder";
        $mode = "create";
        $id = "";
        $name = "";
        $name_arabic = "";
        $description = "";
        $active = "1";
        $sort_order = "";

        return view("admin.product_preorder.create", compact(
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
            $check_exist = ProductPreorder::where(['deleted' => 0, 'name' => $request->name])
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
                    $preorder = ProductPreorder::find($request->id);
                    $preorder->update($ins);
                    $status = "1";
                    $message = "Product Preorder updated successfully";
                } else {
                    $ins['created_uid'] = session("user_id");
                    $ins['created_at'] = gmdate('Y-m-d H:i:s');
                    ProductPreorder::create($ins);
                    $status = "1";
                    $message = "Product Preorder added successfully";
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
        $preorder = ProductPreorder::find($id);
        if ($preorder) {
            $page_heading = "Product Preorder";
            $mode = "edit";
            $id = $preorder->id;
            $name = $preorder->name;
             $name_arabic = $preorder->name_arabic;
            $description = $preorder->description;
            $active = $preorder->active;
            $sort_order = $preorder->sort_order;

            return view("admin.product_preorder.create", compact(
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
        $preorder = ProductPreorder::find($id);

        if ($preorder) {
            $preorder->deleted = 1;
            $preorder->active = 0;
            $preorder->updated_at = gmdate('Y-m-d H:i:s');
            $preorder->updated_uid = session("user_id");
            $preorder->save();
            $status = "1";
            $message = "Product Preorder removed successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        echo json_encode(['status' => $status, 'message' => $message, 'o_data' => $o_data]);
    }

    public function change_status(Request $request)
    {
        $status = "0";
        $message = "";

        if (ProductPreorder::where('id', $request->id)->update(['active' => $request->status])) {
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
            $sorted = ProductPreorder::sort_item($items);

            if ($sorted) {
                $status = 1;
            }

            echo json_encode(['status' => $status, 'message' => $message]);
        } else {
            $page_heading = "Sort Product Preorders";
            $list = ProductPreorder::where(['deleted' => 0])->orderBy('sort_order', 'asc')->get();

            return view("admin.sort", compact('page_heading', 'list'));
        }
    }
}
