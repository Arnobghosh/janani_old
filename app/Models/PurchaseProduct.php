<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PurchaseProduct extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'purchase_id',
        'supplier_id',
        'product_id',
        'color_id',
        'purchase_price',
        'quantity',
        'total_price',
        'total_quantity',
        'payment_amount',
        'remarks',
        'purchase_date',
        'on_purhcase_date',
    ];

    protected static function booted()
    {
        // static::deleting(function ($item) {
        //     if ($item->isForceDeleting()) {
        //         $item->stocks()->forceDelete();
        //     } else {
        //         $item->stocks()->delete();
        //     }
        // });

        // static::restoring(function ($item) {
        //     $item->stocks()->withTrashed()->restore();
        // });
    }

    public function purchase_product()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }


    public function color()
    {
        return $this->belongsTo(Color::class, 'color_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function productLedgers()
    {
        return $this->morphMany(ProductLedger::class, 'transactionable');
    }
}