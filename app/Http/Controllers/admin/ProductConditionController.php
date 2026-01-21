<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProductCondition;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;

class ProductConditionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_heading = "Product Conditions";
        $conditions = ProductCondition::where(['deleted' => 0])
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.product_condition.list', compact('page_heading', 'conditions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_heading = "Product Condition";
        $mode = "create";
        $id = "";
        $name = "";
        $name_arabic = "";
        $description = "";
        $active = "1";
        $sort_order = "";

        return view("admin.product_condition.create", compact(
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

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'name_arabic' => 'required',
        ]);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {
            $check_exist = ProductCondition::where(['deleted' => 0, 'name' => $request->name])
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
                    $condition = ProductCondition::find($request->id);
                    $condition->update($ins);
                    $status = "1";
                    $message = "Product Condition updated successfully";
                } else {
                    $ins['created_uid'] = session("user_id");
                    $ins['created_at'] = gmdate('Y-m-d H:i:s');
                    ProductCondition::create($ins);
                    $status = "1";
                    $message = "Product Condition added successfully";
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
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $condition = ProductCondition::find($id);
        if ($condition) {
            $page_heading = "Product Condition";
            $mode = "edit";
            $id = $condition->id;
            $name = $condition->name;
            $name_arabic = $condition->name_arabic;
            $description = $condition->description;
            $active = $condition->active;
            $sort_order = $condition->sort_order;

            return view("admin.product_condition.create", compact(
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
        $condition = ProductCondition::find($id);

        if ($condition) {
            $condition->deleted = 1;
            $condition->active = 0;
            $condition->updated_at = gmdate('Y-m-d H:i:s');
            $condition->updated_uid = session("user_id");
            $condition->save();
            $status = "1";
            $message = "Product Condition removed successfully";
        } else {
            $message = "Sorry!.. You cant do this?";
        }

        echo json_encode(['status' => $status, 'message' => $message, 'o_data' => $o_data]);
    }

    public function change_status(Request $request)
    {
        $status = "0";
        $message = "";

        if (ProductCondition::where('id', $request->id)->update(['active' => $request->status])) {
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
            $sorted = ProductCondition::sort_item($items);

            if ($sorted) {
                $status = 1;
            }

            echo json_encode(['status' => $status, 'message' => $message]);
        } else {
            $page_heading = "Sort Product Conditions";
            $list = ProductCondition::where(['deleted' => 0])->orderBy('sort_order', 'asc')->get();

            return view("admin.sort", compact('page_heading', 'list'));
        }
    }
}
