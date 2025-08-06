<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeleteSaleProduct extends Model
{
    use HasFactory;

    protected $table = 'delete_sale_products';
    protected $priamry_id = 'id';

    protected $fillable = [
        'delete_sale_id',
        'sale_id',
        'customer_id',
        'product_id',
        'color_id',
        'sale_price',
        'purchase_price',
        'unit_discount',
        'quantity',
        'serial',
        'sale_date',
        'on_sale_date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function color()
    {
        return $this->belongsTo(Color::class, 'color_id', 'id');
    }

}
