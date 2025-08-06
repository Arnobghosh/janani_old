<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaffLedger extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded;

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id', 'id');
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id', 'id');
    }

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }
}
