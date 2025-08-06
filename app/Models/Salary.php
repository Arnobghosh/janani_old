<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User;

class Salary extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'branch_id',
        'staff_id',
        'month_id',
        'month',
        'year',
        'amount',
        'salary_date',
        'note',
        'fine_amount',
    ];

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id', 'id');
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function fullmonth()
    {
        return $this->belongsTo(Month::class, 'month');
    }

    public function transactionables()
    {
        return $this->morphMany(BankTransaction::class, 'transactionable');
    }
}
