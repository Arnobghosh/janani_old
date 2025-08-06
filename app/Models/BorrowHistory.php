<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BorrowHistory extends Model
{
    use HasFactory, SoftDeletes;


    protected $fillable = [
        'user_id',
        'borrow_id',
        'to_lend',
        'back_amount',
        'remarks',
        'type',
        'transaction_date',
        'cashbook_id',
        'bank_id',
        'branch_id',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function borrow()
    {
        return $this->belongsTo(Borrow::class);
    }

    public function transaction()
    {
        return $this->hasOne(BankTransaction::class, 'borrow_transaction_id', 'id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id', 'id');
    }
    public function transactionables()
    {
        return $this->morphMany(BankTransaction::class, 'transactionable');
    }
}