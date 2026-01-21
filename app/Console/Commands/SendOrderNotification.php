<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\OrderProductsModel;
use App\Models\OrderModel;
use DB;
use Kreait\Firebase\Contract\Database;

class SendOrderNotification extends Command
{
    /**
     * The name and signature of the console command. 
     * 
     * @var string
     */
    protected $signature = 'order:send_order_notification {--uri=}';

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
        $providersList = [];
        $image = '';
        $file_name = '';
        $order_id   = $this->option("uri");

        $order = OrderModel::with('users')->where('order_id', $order_id)->first();

        if (!$order || !$order->users) {
            $this->error("Order or user not found.");
            return 1;
        }

        $user = $order->users;
        
       

        $title = config('global.sale_order_prefix') . date('Ymd', strtotime($order->created_at)) . $order->order_id;
        $description = "Your order has been placed successfully. Check Order Status for details.";
        $ntype = 'order_received';
        $notification_id = time();
        $image = ''; // Optional – update if you have an image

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

        $this->info("Order notification sent to user ID: {$order->order_id}");

        return 0;
    
        
          
        

        
}
}
