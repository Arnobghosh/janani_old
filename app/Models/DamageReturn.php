<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DamageReturn extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
    public function transactionables()
    {
        return $this->morphMany(BankTransaction::class, 'transactionable');
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
    public function supplierlegder()
    {
        return $this->morphMany(SupplierLedger::class, 'transactionable');
    }

    public function damageReturnProducts()
    {
        return $this->hasMany(DamageReturnProduct::class);
    }
}
