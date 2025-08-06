<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'supplier_name',
        'contact_number',
        'address',
        'previous_due',
        'due_amount',
        'remarks',
        'logo',
        'closing_date',
    ];

    public function added_by()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function ledger()
    {
        return $this->hasMany(SupplierLedger::class, 'supplier_id', 'id');
    }

    public function Purchase()
    {
        return $this->hasMany(Purchase::class, 'supplier_id', 'id');
    }

    public function payment()
    {
        return $this->hasMany(Payment::class, 'supplier_id', 'id');
    }


}
