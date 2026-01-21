<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    use HasFactory;

    protected $table = 'user_address';

    protected $fillable = [
        'user_id', 'full_name', 'dial_code', 'phone', 'address','apartment','building_name','street','land_mark','location',
        'country_id', 'area_id', 'city_id', 'address_type',
        'status', 'is_default'
    ];

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

}
