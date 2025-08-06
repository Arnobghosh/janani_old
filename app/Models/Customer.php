<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    use HasApiTokens;


    protected $fillable = [
        'user_id',
        'branch_id',
        'area_id',
        'staff_id',
        'full_name',
        'mobile',
        'address',
        'due_amount',
        'remarks',
    ];


    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }
    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function ledger()
    {
        return $this->hasMany(CustomerLedger::class, 'customer_id', 'id');
    }

    public function sale()
    {
        return $this->hasMany(Sale::class, 'customer_id', 'id');
    }

    public function collection()
    {
        return $this->hasMany(Collection::class, 'customer_id', 'id');
    }

    public function saleproduct()
    {
        return $this->hasMany(SaleProduct::class, 'customer_id', 'id');
    }
}
