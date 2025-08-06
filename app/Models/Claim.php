<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'manufacturer_id',
        'claim_details',
        'claim_amount',
        'status',
        'adjusted_date',
        'remarks',
        'claim_number',
        'adjusted_amount',
        'invoice'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'manufacturer_id','id');
    }

    public function manuLedger(){
        return $this->hasMany(SupplierLedger::class, 'transactionable_id');
    }

    public function transactionables()
    {
        return $this->morphMany(SupplierLedger::class, 'transactionable');
    }
}
