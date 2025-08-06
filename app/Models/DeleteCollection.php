<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeleteCollection extends Model
{
    use HasFactory;

    protected $fillable = [
        'delete_id',
        'user_id',
        'memo_no',
        'manual_memo',
        'customer_id',
        'bank_id',
        'bank_transaction_id',
        'collection_amount',
        'rebate_amount',
        'remarks',
        'cashbook_id',
        'collection_date',
        'on_collection_date',
        'type',
    ];

    
}
