<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Notifications;
use Validator;
use Kreait\Firebase\Contract\Database;

class NotificationController extends Controller
{
     public function __construct(Database $database)
    {
        $this->database = $database;
    }

 public function notifications(Request $request)
    {
        $page_heading = 'Notifications List';
        $notification_list = Notifications::orderBy('id','desc')->get();
        return view('admin.notifications.index', compact('page_heading','notification_list'));
    }


    public function create(Request $request){
        $page_title = "Add New Notifications";
        return view('admin.notifications.form', compact('page_title'));
    }
    
      public function save(Request $request){

          $validator = Validator::make($request->all(),[
            'title'         => 'required',
            'description'   => 'required'
        ]);
        
        if ($validator->fails())
        {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
        }
        else
        {
            $notifications = new Notifications();
                       
            $notifications->title       = $request->title;
            $notifications->description = $request->description;
            $notifications->user_type = $request->usertype??0;
            $notifications->created_at = gmdate('Y-m-d H:i:00');
            $file_name = "";
            $image = '';
           
              if ($file = $request->file("image")) {
                    $response = image_upload($request,'banner_images','image');
                    $dir = config('global.upload_path').config('global.banner_image_upload_dir');
                    $file_name = time() . $file->getClientOriginalName();
                    //$file->move($dir, $file_name);
                    //$file->storeAs(config('global.banner_image_upload_dir'),$file_name,'s3');
                   // $ins['banner_image'] = $file_name;
                    if($response['status']){
                        $ins['banner_image'] = $response['link'];
                        $notifications->image = $response['link'];
                    }else{
                      $notifications->image = "";
                    }
                }
            
            
            
            if($notifications->save())
            {
                $providersList = [];
                //$image = $notifications->image;

                if(!empty($file_name))
                    $file_name = $image;
                

                
                exec("php ".base_path()."/artisan send:admin_notification --id={$notifications->id} > /dev/null 2>&1 &");
               // exec("php ".base_path()."/artisan send:admin_notification --uri=" . $request->usertype." --uri2=" . $notifications->id . " --uri3=" . $image . " > /dev/null 2>&1 & ");
                //\Artisan::call('send:admin_notification --uri='.$request->usertype.' --uri2='.$notifications->id.' --uri3='.$image);
                
               
                $errors = [];
                $status = 1;
                $message = "Notification sent successfully";
            }
        }

        echo json_encode(['status' => $status, 'message' => $message, 'errors' => $errors]);die();
    }
    
    public function delete(Request $request)
    {
        $status="0";
        $message="Something went wrong.";
        $record = Notifications::find($request->id);
        if ($record) {
            $record->delete();
            $status="1";
            $message="Record has been delete successfully";
        }
        echo json_encode(['status'=>$status,'message'=>$message]);
    }
    
    
    
  
    
}