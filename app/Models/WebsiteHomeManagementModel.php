<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteHomeManagementModel extends Model
{
    use HasFactory;
    protected $table = 'website_home_management';

    protected $fillable = ['name', 'type', 'category_id','html_content','heading', 'product_ids', 'banner_ids','sort_order', 'active','category_section_ids', 'slider_ids','cbsc_category_ids','cbsc_shipping_banner_ids','cbsc_banner_id'];

    protected $casts = [
        'product_ids' => 'array',
        'banner_ids' => 'array',
        'category_section_ids' => 'array',
        'slider_ids' => 'array',
        'cbsc_category_ids' => 'array',
        'cbsc_shipping_banner_ids' => 'array',
    ];
}
