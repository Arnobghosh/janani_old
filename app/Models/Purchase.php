<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Purchase extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'user_id',
        'random_number',
        'invoice',
        'manual_invoice',
        'bank_id',
        'transaction_id',
        'cashbook_id',
        'supplier_id',
        'payable_amount',
        'total_quantity',
        'payment_amount',
        'remarks',
        'purchase_date',
        'on_purhcase_date',
    ];

    protected static function booted()
    {
        static::deleting(function ($purchase) {
            if ($purchase->isForceDeleting()) {
                $purchase->purchase_product()->forceDelete();
                $purchase->transactionables()->forceDelete();
                $purchase->supplierlegder()->forceDelete();
            } else {
                $purchase->purchase_product()->delete();
                $purchase->transactionables()->delete();
                $purchase->supplierlegder()->delete();
            }
        });

        static::restoring(function ($purchase) {
            $purchase->purchase_product()->withTrashed()->restore(); // restore child rows
            $purchase->transactionables()->withTrashed()->restore(); // restore child rows
            $purchase->supplierlegder()->withTrashed()->restore(); // restore child rows
        });
    }

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function purchase_product()
    {
        return $this->hasMany(PurchaseProduct::class, 'purchase_id', 'id');
    }

    public function transaction()
    {
        return $this->hasMany(BankTransaction::class, 'purchase_id', 'id');
    }

    public function ledger()
    {
        return $this->hasMany(SupplierLedger::class, 'purchase_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }
    public function transactionables()
    {
        return $this->morphMany(BankTransaction::class, 'transactionable');
    }
    public function payment()
    {
        return $this->hasMany(Payment::class, 'purchase_id', 'id');
    }

    public function supplierlegder()
    {
        return $this->morphMany(SupplierLedger::class, 'transactionable');
    }
}
