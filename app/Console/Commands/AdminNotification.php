<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Kreait\Firebase\Contract\Database;
use App\Models\CommentLikes;
use App\Models\User;
use App\Models\Notifications;
use Illuminate\Support\Facades\Storage;
class AdminNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:admin_notification {--id=}';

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
     public function __construct(Database $database)
     {
         parent::__construct();
         $this->database = $database;
     }

    /**
     * Execute the console command.
     * 
     *
     * @return int
     */
     
      public function handle()
    {
        
        $id = $this->option("id");
        
        

        if (!$id || !($notification = Notifications::find($id))) {
            file_put_contents(storage_path('app/example.txt'), $id."New line\n", FILE_APPEND);
            $this->error("Notification not found.");
            return 1;
        }

        $where = [
            'deleted' => 0,
            'phone_verified' => 1
        ];

        $users = User::where($where)
                     ->whereNotNull('firebase_user_key')
                     ->get();
       
        foreach ($users as $user) {
            $title = $notification->title;
            $description = $notification->description;
            $image = $notification->image;
            $ntype = 'public-notification';

            if (!empty($user->user_device_token)) {
                prepare_notification(
                    $this->database,
                    $user,
                    $title,
                    $description,
                    $ntype,
                    $notification->id,
                    'service',
                    $image
                );
            }
        }

        //$this->info("Notification sent to " . count($users) . " users.");
        return 0;
    }

     
     
}
