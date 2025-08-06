<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeleteStaffCollection extends Model
{
    use HasFactory;

    protected $fillable = [
        'delete_id',
        'user_id',
        'memo_no',
        'manual_memo',
        'staff_id',
        'bank_id',
        'bank_transaction_id',
        'collection_amount',
        'rebate_amount',
        'remarks',
        'collection_date',
        'on_collection_date',
    ];
}
