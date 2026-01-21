<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OrderModel;
use App\Models\OrderProductsModel;
use App\Models\ProductModel;
use App\Models\UserAdress;
use Illuminate\Support\Facades\DB;

class SendOrderEmail extends Command
{
    protected $signature = 'send:send_order_email {--uri=} {--uri2=} {--uri3=} {--uri4=}';
    protected $description = 'Send Order Email';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $subject = 'Your order has been received';
        $to = urldecode($this->option("uri"));
        $order_id = $this->option("uri2");
        $name = urldecode($this->option("uri3"));
        $user_id = $this->option("uri4");

        $page_heading = "Orders Details";
        $filter['order_id'] = $order_id;
        //$currency = 'D';
        $currency = '<img src="' . config('global.default_currency_code') . '" alt="' . config('global.default_currency_code') . '" width="16" style="vertical-align: middle;">';


        // Pagination logic (optional if needed)
        $page = 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        // Fetch products grouped by vendor
        $list = OrderProductsModel::where('order_id', $order_id)->with('product')->get();
        $sub_orders = $list->groupBy('vendor_id');
        $all_sub_orders = [];

        foreach ($sub_orders as $vendor_id => $items) {
            $products = [];

            foreach ($items as $val) {
                list($status, $product, $message) = ProductModel::getProductVariant($val->product_id, $val->product_attribute_id);
                $product = process_product_data_api($product);

                $product['quantity'] = $val->quantity;
                $product['price'] = $val->price;

                $products[] = $product;
            }

            $all_sub_orders[] = (object)[
                'order_status_text' => order_status($items->first()->order_status),
                'status' => $items->first()->order_status,
                'productList' => $products
            ];
        }

        $sub_orders = $all_sub_orders;

        // Detailed order list
        $list = OrderProductsModel::get_order_details($filter)->skip($offset)->take($limit)->get();
        $list = process_order($list);

        // Get main order
        $order = OrderModel::where('order_id', $order_id)->first();
        if ($order) {
            $order->status_text = order_status($order->status ?? 0);
            $order->address = UserAdress::get_address_details($order->address_id);
        }

       // $currency= 'AED';
        $currency = '<img src="' . config('global.default_currency_code') . '" alt="' . config('global.default_currency_code') . '" width="16" style="vertical-align: middle;">';
        // Send email
        $mailbody = view('mail.order_success', compact('page_heading', 'list', 'order', 'sub_orders','currency'))->render();
        send_email($to, $subject, $mailbody);

        // Generate PDF (optional)
       // make_pdf($order, $name, $currency);
    }
}
