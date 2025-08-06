<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseReturn extends Model
{
    use HasFactory, SoftDeletes;

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id', 'id');
    }

    public function return_product()
    {
        return $this->hasMany(PurchaseReturnProduct::class, 'purchase_delete_id', 'id');
    }
    public function transactionables()
    {
        return $this->morphMany(BankTransaction::class, 'transactionable');
    }

    public function supplierlegder()
    {
        return $this->morphMany(SupplierLedger::class, 'transactionable');
    }
    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
