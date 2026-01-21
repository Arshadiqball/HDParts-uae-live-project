<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class BrandModel extends Model
{
    use HasFactory;

    protected $table = 'brands';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'name_ar',
        'slug',
        'logo',
        'active',
        'deleted',
        'created_at',
        'updated_at',
        'created_uid',
        'updated_uid'
    ];

    public static function sort_item($item = [])
    {
        if (!empty($item)) {
            DB::beginTransaction();
            try {
                $i = 0;
                foreach ($item as $key) {
                    self::where('id', $key)
                        ->update(['sort_order' => $i]);
                    $i++;
                }
                DB::commit();
                return 1;
            } catch (\Exception $e) {
                DB::rollback();
                return 0;
            }
        } else {
            return 0;
        }
    }

    public function industry()
    {
        return $this->belongsTo(IndustryType::class, 'industry_type');
    }
    public function getLogoAttribute($value)
    {
        if ($value) {
            // Assuming you have a helper for uploaded images
            return get_uploaded_image_url($value, 'brand_image_upload_dir');
        } else {
            
            return '';
        }
    }

}