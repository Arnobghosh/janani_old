<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'branch_id',
        'investor_name',
        'mobile',
        'address',
        'previous_invest',
        'current_balance',
        'opening_date',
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
        return $this->hasMany(InvestorLedger::class, 'investor_id', 'id');
    }

    public function invest()
    {
        return $this->hasMany(InvestHistory::class, 'investor_id', 'id');
    }
}
