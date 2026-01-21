<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OrderModel;
use App\Models\OrderServiceModel;
use App\Models\OrderServiceItemsModel;
use Kreait\Firebase\Contract\Database;

class UpdateOrderStatusPush extends Command
{
    /**
     * The name and signature of the console command. 
     * 
     * @var string
     */
    protected $signature = 'order:update_status {order_id} {status}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
     public $database = '';
     public $status_text = '';
    public function __construct(Database $database)
    {
        parent::__construct();
        $this->database = $database;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        
         $order_id = $this->argument('order_id');
        $status_code = $this->argument('status');
        $status_text = order_status($status_code);

        $order = OrderModel::with('users')->where('order_id', $order_id)->first();

        if (!$order || !$order->users) {
            $this->error("Order or user not found for order_id: {$order_id}");
            return 1;
        }

        // Update order status
        $order->status = $status_code;
        $order->save();

        $user = $order->users;
        $title = config('global.sale_order_prefix') . date('Ymd', strtotime($order->created_at)) . $order->order_id;
        $description = "Your order status has been updated to {$status_text}.";
        $ntype = 'order_status';
        $notification_id = time();
        $image = ''; // Optional

        // Use helper function to handle Firebase + Push
        prepare_notification(
            $this->database,
            $user,
            $title,
            $description,
            $ntype,
            $notification_id,
            'order',
            $image,
            $order->order_id 
        );

        $this->info("Order status updated and notification sent using prepare_notification()");
        return 0;
        
        
        
        
         
        

    }
}
