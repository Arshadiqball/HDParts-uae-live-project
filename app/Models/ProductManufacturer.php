<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductManufacturer extends Model
{
    protected $table = 'product_manufacturers';

    protected $fillable = [
        'name',
        'name_ar',
        'description',
        'active',
        'deleted',
        'sort_order',
        'created_uid',
        'updated_uid'
    ];

    protected $casts = [
        'active' => 'boolean',
        'deleted' => 'boolean',
    ];

    public static function sort_item($items)
    {
        $count = 1;
        if (count($items) > 0) {
            foreach ($items as $item) {
                $details = self::find($item);
                if ($details) {
                    $details->sort_order = $count;
                    $details->save();
                }
                $count++;
            }
        }
        return TRUE;
    }
}
