<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpeningStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'invoice',
        'manual_invoice',
        'product_id',
        'color_id',
        'purchase_price',
        'quantity',
        'total_purhcase_price',
        'serial',
        'stock_date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function color()
    {
        return $this->belongsTo(Color::class, 'color_id', 'id');
    }

    public function productLedgers()
    {
        return $this->morphMany(ProductLedger::class, 'transactionable');
    }
}
