<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeletePurchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'deleted_id',
        'user_id',
        'random_number',
        'invoice',
        'manual_invoice',
        'bank_id',
        'transaction_id',
        'cashbook_id',
        'supplier_id',
        'payable_amount',
        'total_quantity',
        'payment_amount',
        'remarks',
        'purchase_date',
        'on_purhcase_date',
    ];
}
