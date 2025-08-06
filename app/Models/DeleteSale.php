<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeleteSale extends Model
{
    use HasFactory;

    protected $table = 'delete_sales';
    protected $priamry_id = 'id';

    protected $fillable = [
        'user_id',
        'invoice',
        'manual_invoice',
        'customer_id',
        'total_sale_cost',
        'total_amount',
        'total_discount',
        'total_quantity',
        'collection_amount',
        'delivery_charge',
        'courier_name',
        'tracking_code',
        'type',
        'remarks',
        'cashbook_id',
        'bank_transaction_id',
        'sale_date',
        'on_sale_date',
    ];
}
