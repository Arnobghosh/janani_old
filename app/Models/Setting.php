<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'mobile',
        'email',
        'address',
        'facebook_link',
        'web_address',
        'low_stock',
        'logo',
    ];
}
