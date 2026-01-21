<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeManagementModel extends Model
{
    use HasFactory;
    protected $table = 'home_management';

    protected $fillable = ['name','name_arabic', 'type', 'category_id', 'product_ids', 'banner_ids','sort_order', 'active','category_section_ids', 'slider_ids','brand_ids'];

    protected $casts = [
        'product_ids' => 'array',
        'banner_ids' => 'array',
        'category_section_ids' => 'array',
        'slider_ids' => 'array',
        'brand_ids' => 'array'
    ];
}
