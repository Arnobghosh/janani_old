<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeletePurchaseProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'purchase_delete_id',
        'supplier_id',
        'product_id',
        'color_id',
        'purchase_price',
        'quantity',
        'total_price',
        'payable_amount',
        'total_quantity',
        'payment_amount',
        'serial',
        'remarks',
        'purchase_date',
        'on_purhcase_date',
    ];


}
