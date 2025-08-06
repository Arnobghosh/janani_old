<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductLedger extends Model
{
    use HasFactory;

    protected $table = 'product_ledgers';
    protected $primary_id = 'id';

    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo(Product::class,);
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }
    public function ledgerable()
    {
        return $this->morphTo();
    }
}
