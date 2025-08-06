<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pettycash extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cashbook_id',
        'pettycash_balance',
        'opening_date'
    ];

}
