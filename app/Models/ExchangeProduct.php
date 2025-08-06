<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExchangeProduct extends Model
{
    use HasFactory;

    protected $table        = 'exchange_products';
    protected $primary_id   = 'id';

    public function sale_product()
    {
        return $this->belongsTo(SaleProduct::class, 'sale_product_id', 'id');
    }

}
