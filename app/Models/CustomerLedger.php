<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerLedger extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'customer_id',
        'sale_id',
        'collection_id',
        'cash_adjust_id',
        'sale_return_id',
        'purpose',
        'debit',
        'credit',
        'type',
        'remarks',
        'transaction_date',
        'on_transaction_date',
    ];

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    public function sale_return()
    {
        return $this->belongsTo(SaleReturn::class);
    }
}
