<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'invoice',
        'manual_invoice',
        'customer_id',
        'total_amount',
        'total_discount',
        'discount_percentage',
        'total_quantity',
        'collection_amount',
        'delivery_charge',
        'courier_name',
        'tracking_code',
        'type',
        'remarks',
        'cashbook_id',
        'bank_transaction_id',
        'sale_date',
        'on_sale_date',
        'area_id',
        'staff_id',
        'branch_id',
    ];

    protected static function booted()
    {
        static::deleting(function ($sale) {
            if ($sale->isForceDeleting()) {
                $sale->sale_product()->forceDelete();
                $sale->transactionables()->forceDelete();
                $sale->customerledger()->forceDelete();
                $sale->staff_ledger()->forceDelete();
                $sale->expense()->forceDelete();
                $sale->damage()->forceDelete();
            } else {
                $sale->sale_product()->delete();
                $sale->transactionables()->delete();
                $sale->customerledger()->delete();
                $sale->staff_ledger()->delete();
                $sale->expense()->delete();
                $sale->damage()->delete();
            }
        });

        static::restoring(function ($sale) {
            $sale->sale_product()->withTrashed()->restore(); // restore child rows
            $sale->transactionables()->withTrashed()->restore(); // restore child rows
            $sale->customerledger()->withTrashed()->restore(); // restore child rows
            $sale->staff_ledger()->withTrashed()->restore(); // restore child rows
            $sale->expense()->withTrashed()->restore(); // restore child rows
            $sale->damage()->withTrashed()->restore(); // restore child rows
        });
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id', 'id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function dsr()
    {
        return $this->belongsTo(User::class, 'dsr_id', 'id');
    }
    public function delivery()
    {
        return $this->belongsTo(User::class, 'delivery_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }


    public function sale_product()
    {
        return $this->hasMany(SaleProduct::class, 'sale_id', 'id');
    }

    public function sale_return()
    {
        return $this->hasOne(SaleReturn::class, 'sale_id', 'id');
    }

    public function sale_return_product()
    {
        return $this->hasMany(SaleReturnProduct::class, 'sale_id', 'id');
    }

    public function banktransaction()
    {
        return $this->hasMany(BankTransaction::class, 'sale_id', 'id');
    }
    public function staff_ledger()
    {
        return $this->hasMany(StaffLedger::class, 'sale_id', 'id');
    }
    public function transactionables()
    {
        return $this->morphMany(BankTransaction::class, 'transactionable');
    }

    public function stockLedgers()
    {
        return $this->morphMany(StockLedger::class, 'transactionable');
    }

    public function customerledger()
    {
        return $this->hasMany(CustomerLedger::class, 'sale_id', 'id');
    }

    public function damage()
    {
        return $this->hasMany(Damage::class, 'sale_id', 'id');
    }

    public function expense()
    {
        return $this->hasMany(Expense::class, 'sale_id', 'id');
    }
}
