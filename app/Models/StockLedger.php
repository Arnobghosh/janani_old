<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLedger extends Model
{
    use HasFactory;

    protected $table = 'stock_ledgers';
    protected $primary_id = 'id';

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class,);
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class,);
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
