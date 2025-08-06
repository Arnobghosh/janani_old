<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DamageShortProduct extends Model
{
    use HasFactory;
    

    public function company(){
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function damage_short_list()
    {
        return $this->hasMany(DamageShortProductrList::class);
    }
}
