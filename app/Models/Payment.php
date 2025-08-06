<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function ledger()
    {
        return $this->belongsTo(SupplierLedger::class, 'payment_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function transactionables()
    {
        return $this->morphMany(BankTransaction::class, 'transactionable');
    }
    public function legerable()
    {
        return $this->morphMany(SupplierLedger::class, 'transactionable');
    }
}
