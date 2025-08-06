<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exchange extends Model
{
    use HasFactory;

    protected $table        = 'exchanges';
    protected $primary_id   = 'id';

    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id', 'id');
    }

    public function products()
    {
        return $this->hasMany(ExchangeNewProduct::class, 'exhcange_id', 'id');
    }

    public function old_product()
    {
        return $this->hasMany(ExchangeProduct::class, 'exchange_id', 'id');
    }

}
