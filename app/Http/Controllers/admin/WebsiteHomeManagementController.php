<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WebsiteHomeManagementModel;
use App\Models\WebsiteHomeBannerModel;
use App\Models\Categories;
use App\Models\ProductModel;
use App\Models\WebsiteBannerModel;
use Illuminate\Http\JsonResponse;
use Validator;

class WebsiteHomeManagementController extends Controller
{
    public function index()
    {
        //
        $page_heading = "Website Home Management";
        $items = WebsiteHomeManagementModel::orderBy('sort_order')->get();
        // dd($countries);
        return view('admin.website_home_management.list', compact('page_heading', 'items'));
    }
    
   
   public function create()
    {
        $page_heading = "Create Website Home Management";
        $mode = "create";

        $record = (object)[
            'id' => '',
            'name' => '',
            'heading' => '',
            'type' => '',
            'category_id' => '',
            'product_ids' => [],
            'banner_ids' => [],
            'category_section_ids'=>[],
            'slider_ids' =>[],
            'active' => 1,
        ];

        return view("admin.website_home_management.create", compact('page_heading', 'mode', 'record'));
    }

    public function updateSortOrder(Request $request)
    {
        $ids = $request->input('ids');

        if (is_array($ids)) {
            foreach ($ids as $position => $id) {
                WebsiteHomeManagementModel::where('id', $id)->update(['sort_order' => $position]);
            }
            return response()->json(['status' => 1, 'message' => 'Sort order updated successfully.']);
        }

        return response()->json(['status' => 0, 'message' => 'Invalid data.']);
    }



   public function edit($id)
    {
        $page_heading = "Edit Website Home Management Element";
        $mode = "edit";

        $record = WebsiteHomeManagementModel::findOrFail($id);
        
        $record->product_ids = json_decode($record->product_ids, true) ?? [];
        $record->banner_ids = json_decode($record->banner_ids, true) ?? [];
        $record->category_section_ids = json_decode($record->category_section_ids, true) ?? [];
        $record->slider_ids = json_decode($record->slider_ids, true) ?? [];

        $record->cbsc_category_ids = json_decode($record->cbsc_category_ids, true) ?? [];
         $record->cbsc_banner_id = json_decode($record->cbsc_banner_id, true) ?? [];
        $record->cbsc_shipping_banner_ids = json_decode($record->cbsc_shipping_banner_ids, true) ?? [];
            

        return view("admin.website_home_management.create", compact('page_heading', 'mode', 'record'));
    }



    public function store(Request $request)
    {
        $status = "0";
        $message = "";
        $errors = [];

        $validator = Validator::make($request->all(), [
            'name'        => 'required|string',
            'heading'        => 'required|string',
            'type'        => 'required|string|in:category,product,banner,html_content,product_section,category_section,slider,review_products,category_banner_shipping,banner_section',
            'category_id' => 'nullable|integer',
            'product_ids' => 'nullable|array',
            'banner_ids'  => 'nullable|array',
            'category_section_ids' => 'nullable|array',
            'html_content' => 'required_if:type,html_content|string|nullable',
            'slider_ids'           => 'nullable|array',
            'cbsc_category_ids' => 'nullable|array',
            'cbsc_banner_id'     => 'nullable|integer',
            'cbsc_shipping_banner_ids' => 'nullable|array',
            'active'      => 'required|boolean',
            'id'          => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occurred";
            $errors = $validator->messages();
        } else {
            $input = $request->all();
            if ($input['type'] === 'category_section' && (empty($input['category_section_ids']) || !is_array($input['category_section_ids']))) {
                return response()->json([
                    'status' => '0',
                    'message' => 'Validation error occurred',
                    'errors' => ['category_section_ids' => 'This field is required and must be an array when type is category_section.']
                ]);
            }

            $check_exist = WebsiteHomeManagementModel::where('name', $request->name)
                ->when($request->id, function ($query) use ($request) {
                    $query->where('id', '!=', $request->id);
                })
                ->first();

            if (!$check_exist) {
                $data = [
                    'name'        => $input['name'],
                    'heading'        => $input['heading'],
                    'type'        => $input['type'],
                    'category_id' => $input['category_id'] ?? 0,
                    'product_ids' => json_encode($input['product_ids'] ?? []),
                    'banner_ids'  => json_encode($input['banner_ids'] ?? []),
                    'category_section_ids' => json_encode($input['category_section_ids'] ?? []),
                    'slider_ids'           => json_encode($input['slider_ids'] ?? []),
                    'cbsc_category_ids'    => json_encode($input['cbsc_category_ids'] ?? []),
                    'cbsc_banner_id'       => $input['cbsc_banner_id'] ?? 0,
                    'cbsc_shipping_banner_ids' => json_encode($input['cbsc_shipping_banner_ids'] ?? []),
                    'html_content'         => $input['html_content'] ?? null,
                    'active'      => $input['active']
                ];
                
                if (!empty($input['id'])) {
                    $record = WebsiteHomeManagementModel::find($input['id']);
                    if ($record) {
                        $record->update($data);
                        $status = "1";
                        $message = "Element updated successfully.";
                    } else {
                        $status = "0";
                        $message = "Element not found.";
                    }
                } else {
                     $maxSort = WebsiteHomeManagementModel::max('sort_order');
                     $data['sort_order'] = $maxSort ? $maxSort + 1 : 1;
                    WebsiteHomeManagementModel::create($data);
                    $status = "1";
                    $message = "Element created successfully.";
                }
            } else {
                $status = "0";
                $message = "Name should be unique.";
                $errors['name'] = $request->name . " already exists.";
            }
        }

        return response()->json([
            'status'  => $status,
            'message' => $message,
            'errors'  => $errors
        ]);
    }




     public function show($id)
    {
        //
    }
    public function destroy($id)
    {
        $status = "0";
        $message = "";
        $o_data = [];

        $record = WebsiteHomeManagementModel::find($id);

        if ($record) {
            $record->delete();
            $status = "1";
            $message = "Element deleted permanently.";
        } else {
            $message = "Record not found.";
        }

        echo json_encode([
            'status' => $status,
            'message' => $message,
            'o_data' => $o_data
        ]);
    }


    public function getItemsByType(Request $request)
    {
        $type = $request->query('type');
        $items = [];

        switch ($type) {
            case 'category':
                $items = Categories::where('deleted', 0)->select('id', 'name')->get();
                break;
            case 'product':
                $items = ProductModel::where('deleted', 0)->select('id', 'product_name as name')->get();
                break;
            case 'review_products':
            $items = ProductModel::where('deleted', 0)->select('id', 'product_name as name')->get();
                break;
            case 'banner':
                $items = WebsiteHomeBannerModel::select('id', 'name as name')->get();
                break;
            case 'category_section':
                $items = Categories::where('deleted', 0)->select('id', 'name')->get();
                break;
            case 'shipping_banner':
              $items = WebsiteHomeBannerModel::select('id', 'name as name')->get();
                break;
            case 'slider':
                $items = WebsiteBannerModel::where(['active' => 1,'banner_type' => 1])->get(['id', 'banner_title as name']);
                break;

           
        }
        
        return response()->json($items);
    }
    public function getProductsByCategory(Request $request)
    {
        $categoryId = $request->query('category_id');

        $products = ProductModel::where('default_category_id', $categoryId)
            ->where('deleted', 0)
            ->select('id', 'product_name as name')
            ->get();

        return response()->json($products);
    }
}

