<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeleteBankTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'deleted_by',
        'user_id',
        'bank_id',
        'purhcase_id',
        'payment_id',
        'sale_id',
        'collection_id',
        'expense_id',
        'tranaction_note',
        'purpose',
        'debit',
        'credit',
        'remarks',
        'type',
        'transaction_date',
        'on_transaction_date',
    ];
}
