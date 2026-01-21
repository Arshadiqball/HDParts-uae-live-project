<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProductSupplier;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;

class ProductSupplierController extends Controller
{
    public function index()
    {
        $page_heading = "Product Supplier";
        $suppliers = ProductSupplier::where(['deleted' => 0])
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.product_supplier.list', compact('page_heading', 'suppliers'));
    }

    public function create()
    {
        $page_heading = "Product Supplier";
        $mode = "create";
        $id = "";
        $name = "";
        $name_ar = "";
        $description = "";
        $active = "1";
        $sort_order = "";

        return view("admin.product_supplier.create", compact(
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
            $check_exist = ProductSupplier::where(['deleted' => 0, 'name' => $request->name])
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
                    $supplier = ProductSupplier::find($request->id);
                    $supplier->update($ins);
                    $status = "1";
                    $message = "Product Supplier updated successfully";
                } else {
                    $ins['created_uid'] = session("user_id");
                    $ins['created_at'] = gmdate('Y-m-d H:i:s');
                    ProductSupplier::create($ins);
                    $status = "1";
                    $message = "Product Supplier added successfully";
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
        $supplier = ProductSupplier::find($id);
        if ($supplier) {
            $page_heading = "Product Supplier";
            $mode = "edit";
            $id = $supplier->id;
            $name = $supplier->name;
            $name_ar = $supplier->name_ar ?? '';
            $description = $supplier->description;
            $active = $supplier->active;
            $sort_order = $supplier->sort_order;

            return view("admin.product_supplier.create", compact(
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
        $supplier = ProductSupplier::find($id);

        if ($supplier) {
            $supplier->deleted = 1;
            $supplier->active = 0;
            $supplier->updated_at = gmdate('Y-m-d H:i:s');
            $supplier->updated_uid = session("user_id");
            $supplier->save();
            $status = "1";
            $message = "Product Supplier removed successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        echo json_encode(['status' => $status, 'message' => $message, 'o_data' => $o_data]);
    }

    public function change_status(Request $request)
    {
        $status = "0";
        $message = "";

        if (ProductSupplier::where('id', $request->id)->update(['active' => $request->status])) {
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
            $sorted = ProductSupplier::sort_item($items);

            if ($sorted) {
                $status = 1;
            }

            echo json_encode(['status' => $status, 'message' => $message]);
        } else {
            $page_heading = "Sort Product Supplier";
            $list = ProductSupplier::where(['deleted' => 0])->orderBy('sort_order', 'asc')->get();

            return view("admin.sort", compact('page_heading', 'list'));
        }
    }
}
