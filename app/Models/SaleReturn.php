<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'reason',
        'type',
        'user_id',
        'invoice',
        'customer_id',
        'total_sale_cost',
        'total_amount',
        'total_quantity',
        'return_amount',
        'total_discount',
        'ledger_id',
        'return_date',
        'on_return_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id', 'id');
    }
    
    public function return_data()
    {
        return $this->hasMany(SaleReturnProduct::class,'sale_return_id', 'id');
    }

}
