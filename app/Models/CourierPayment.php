<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourierPayment extends Model
{
    use HasFactory;

    public function courier()
    {
        return $this->belongsTo(CourierService::class, 'courier_id', 'id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id', 'id');
    }

    public function added_by()
    {
        return $this->belongsTo(User::class, 'added_id', 'id');
    }
}
