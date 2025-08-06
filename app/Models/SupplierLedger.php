<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SupplierLedger extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'purchase_id',
        'payment_id',
        'return_id',
        'supplier_id',
        'debit',
        'credit',
        'type',
        'remarks',
        'purpose',
        'transaction_date',
        'on_transaction_date',
        'branch_id',

    ];

    public function ledger()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id', 'id');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class, 'payment_id', 'id');
    }
}