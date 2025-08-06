<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarrantySender extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'mobile', 'status'];
}
