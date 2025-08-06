<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShortProductList extends Model
{
    use HasFactory;

    public function product(){
        return $this->belongsTo(Product::class);
    }
    public function short_product(){
        return $this->belongsTo(ShortProduct::class);
    }
        public function productLedgers()
    {
        return $this->morphMany(ProductLedger::class, 'transactionable');
    }
}
