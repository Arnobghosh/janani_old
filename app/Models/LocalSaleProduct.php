<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LocalSaleProduct extends Model
{
    use HasFactory, SoftDeletes;

    public function productLedgers()
    {
        return $this->morphMany(ProductLedger::class, 'transactionable');
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function localSale()
    {
        return $this->belongsTo(LocalSale::class);
    }
}
