<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    use HasFactory;

        /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'color_name',
        'status',
    ];

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function opstock()
    {
        return $this->hasMany(OpeningStock::class, 'color_id', 'id');
    }

    public function colorstock()
    {
        return $this->hasMany(ColorStock::class, 'color_id', 'id');
    }

    public function purchase_color()
    {
        return $this->hasMany(PurchaseProduct::class, 'color_id', 'id');
    }

    public function sale_color()
    {
        return $this->hasMany(SaleProduct::class, 'color_id', 'id');
    }

    public function colorserial()
    {
        return $this->hasMany(Product_serial::class, 'color_id', 'id');
    }

}
