<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LocalSale extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];

    protected static function booted()
    {
        static::deleting(function ($sale) {
            if ($sale->isForceDeleting()) {
                $sale->localSaleProduct()->forceDelete();
                $sale->transactionables()->forceDelete();
                $sale->customerledger()->forceDelete();
            } else {
                $sale->localSaleProduct()->delete();
                $sale->transactionables()->delete();
                $sale->customerledger()->delete();
            }
        });

        static::restoring(function ($sale) {
            $sale->localSaleProduct()->withTrashed()->restore(); // restore child rows
            $sale->transactionables()->withTrashed()->restore(); // restore child rows
            $sale->customerledger()->withTrashed()->restore(); // restore child rows

        });
    }

    public function transactionables()
    {
        return $this->morphMany(BankTransaction::class, 'transactionable');
    }

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
    public function customerledger()
    {
        return $this->hasOne(CustomerLedger::class, 'local_sale_id', 'id');
    }

    public function localSaleProduct()
    {
        return $this->hasMany(LocalSaleProduct::class);
    }
}
