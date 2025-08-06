<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeletePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'deleted_by',
        'user_id',
        'payment_no',
        'manual_number',
        'supplier_id',
        'bank_id',
        'payment_amount',
        'type',
        'remarks',
        'cashbook_id',
        'payment_date',
        'on_payment_date',
    ];

}
