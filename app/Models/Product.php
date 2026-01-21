<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'product';

    protected $fillable = [
        'product_type',
        'product_name',
        'product_part_number',
        'minimum_order_quantity',
        'is_wholesale',
        'wholesale_quantity',
        'wholesale_discount_percentage',
        'product_name_arabic',
        'product_desc_full',
        'product_desc_full_arabic',
        'product_desc_short',
        'buy_return_policy',
        'product_video_url',
        'product_desc_short_arabic',
        'product_vender_id',
        'meta_title',
        'meta_keyword',
        'meta_description',
        'default_category_id',
        'product_brand_id',
        'brand_model_id',
        'model_option_id',
        'product_condition_id',
        'product_provider_id',
        'product_origin_id',
        'weight',
        'length',
        'width',
        'height',
        'product_measurement_id',
        'featured',
        'recommended',
        'boxcount',
        'activity_id',
        'shipment_and_policies',
        'new_arrival',
        'trending',
        'home_decor',
        'fashion',
        'extra_info',
        'extra_info_title',
        'video',
        'thumbnail',
        'product_created_by',
        'product_updated_by',
        'product_status',
        'product_vendor_status',
        'product_deleted',
        'product_variation_type',
        'product_taxable',
        'product_unique_iden'
    ];
}
