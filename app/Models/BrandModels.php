<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class BrandModels extends Model
{
    use HasFactory;

    protected $table = 'brand_models';
    protected $primaryKey = 'model_id';

    protected $fillable = [
        'brand_id',
        'model_name',
        'model_name_arabic',
        'active',
        'deleted',
        'created_at',
        'updated_at'
    ];

    public function brand()
    {
        return $this->belongsTo(BrandModel::class, 'brand_id', 'id');
    }

    public static function get_data($brand_id)
    {
        return self::select('brand_models.*', 'brands.name as brand_name')
            ->leftJoin('brands', 'brands.id', '=', 'brand_models.brand_id')
            ->where('brand_models.deleted', 0)
            ->where('brand_models.brand_id', $brand_id)
            ->orderBy('brand_models.model_id', 'desc')
            ->paginate(10);
    }

    public static function saveData($data)
    {
        if (!empty($data['model_id'])) {
            $model = self::find($data['model_id']);
            if ($model) {
                $model->update([
                    'brand_id' => $data['brand_id'],
                    'model_name' => $data['model_name'],
                    'model_name_arabic' => $data['model_name_arabic'] ?? '',
                    'updated_at' => gmdate('Y-m-d H:i:s')
                ]);
                return 1;
            }
        } else {
            self::create([
                'brand_id' => $data['brand_id'],
                'model_name' => $data['model_name'],
                'model_name_arabic' => $data['model_name_arabic'] ?? '',
                'created_at' => gmdate('Y-m-d H:i:s'),
                'updated_at' => gmdate('Y-m-d H:i:s')
            ]);
            return 1;
        }
        return 0;
    }
}