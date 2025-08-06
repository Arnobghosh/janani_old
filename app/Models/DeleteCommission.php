<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeleteCommission extends Model
{
    use HasFactory;

    protected $fillable = [
        'deleted_id',
        'user_id',
        'supplier_id',
        'commission_amount',
        'remarks',
        'type',
        'transaction_date',
        'bank_transaction_id',
        'cashbook_id',
        'ledger_id'
    ];
}
