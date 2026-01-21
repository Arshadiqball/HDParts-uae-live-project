<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class ModelOptions extends Model
{
    use HasFactory;

    protected $table = 'model_options';
    protected $primaryKey = 'option_id';

    protected $fillable = [
        'model_id',
        'option_name',
        'option_name_ar',
        'start_year',
        'end_year',
        'active',
        'deleted',
        'created_at',
        'updated_at'
    ];

    public function brandModel()
    {
        return $this->belongsTo(BrandModels::class, 'model_id', 'model_id');
    }

    public static function get_data($model_id)
    {
        return self::select('model_options.*', 'brand_models.model_name', 'brands.name as brand_name')
            ->leftJoin('brand_models', 'brand_models.model_id', '=', 'model_options.model_id')
            ->leftJoin('brands', 'brands.id', '=', 'brand_models.brand_id')
            ->where('model_options.deleted', 0)
            ->where('model_options.model_id', $model_id)
            ->orderBy('model_options.option_id', 'desc')
            ->paginate(10);
    }

    public static function saveData($data)
    {
        if (!empty($data['option_id'])) {
            $option = self::find($data['option_id']);
            if ($option) {
                $option->update([
                    'model_id' => $data['model_id'],
                    'option_name' => $data['option_name'],
                    'option_name_ar' => $data['option_name_ar'] ?? '',
                    'start_year' => $data['start_year'] ?? '',
                    'end_year' => $data['end_year'] ?? '',
                    'updated_at' => gmdate('Y-m-d H:i:s')
                ]);
                return 1;
            }
        } else {
            self::create([
                'model_id' => $data['model_id'],
                'option_name' => $data['option_name'],
                'option_name_ar' => $data['option_name_ar'] ?? '',
                'start_year' => $data['start_year'] ?? '',
                'end_year' => $data['end_year'] ?? '',
                'created_at' => gmdate('Y-m-d H:i:s'),
                'updated_at' => gmdate('Y-m-d H:i:s')
            ]);
            return 1;
        }
        return 0;
    }
}