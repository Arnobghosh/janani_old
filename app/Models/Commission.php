<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Commission extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'supplier_id',
        'commission_amount',
        'remarks',
        'type',
        'transaction_date',
        'bank_transaction_id',
        'cashbook_id',
        'ledger_id',
        'branch_id'
    ];

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function bank_transaction()
    {
        return $this->belongsTo(BankTransaction::class, 'bank_transaction_id', 'id');
    }

    public function supplierlegder()
    {
        return $this->morphMany(SupplierLedger::class, 'transactionable');
    }

    public function transactionables()
    {
        return $this->morphMany(BankTransaction::class, 'transactionable');
    }
}