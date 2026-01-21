<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteHomeBannerModel extends Model
{
   
    use HasFactory;

    protected $table = 'website_banners'; // Table name

    protected $fillable = ['name', 'description', 'banner_image', 'active','button_text', 'deleted','applies_to','category_id','product_id']; // Mass-assignable attributes

    /**
     * Accessor to get the full URL for the blog image.
     *
     * @param string $value
     * @return string
     */
    public function getBannerImageAttribute($value)
    {
        if ($value) {
            return get_uploaded_image_url($value, 'banner_image_upload_dir');
        }
        return '';
    }
   
}
