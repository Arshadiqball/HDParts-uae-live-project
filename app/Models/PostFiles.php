<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostFiles extends Model
{
    use HasFactory;
    public $appends = ['full_url','thumb_image_url'];
 
    public function getFullUrlAttribute(){
        return get_uploaded_image_url($this->url,'post_image_upload_dir');
    }
    public function getThumbImageUrlAttribute(){
        return get_uploaded_image_url($this->thumb_image,'post_image_upload_dir');
    }
}
