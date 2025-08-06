<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    use HasRoles;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function warranty()
    {
        return $this->hasMany(Warranty::class, 'user_id', 'id');
    }

    public function brand()
    {
        return $this->hasMany(Brand::class, 'user_id', 'id');
    }

    public function unit()
    {
        return $this->hasMany(Unit::class, 'user_id', 'id');
    }

    public function product()
    {
        return $this->hasMany(Product::class, 'user_id', 'id');
    }

    public function supplier()
    {
        return $this->hasMany(Supplier::class, 'user_id', 'id');
    }

    public function supplierledger()
    {
        return $this->hasMany(SupplierLedger::class, 'user_id', 'id');
    }

    public function bank()
    {
        return $this->hasMany(Bank::class, 'user_id', 'id');
    }

    public function purchase()
    {
        return $this->hasMany(Purchase::class, 'user_id', 'id');
    }

    public function customer()
    {
        return $this->hasMany(Customer::class, 'user_id', 'id');
    }

    public function customer_ledger()
    {
        return $this->hasMany(CustomerLedger::class, 'user_id', 'id');
    }

    public function sale()
    {
        return $this->hasMany(Sale::class, 'user_id', 'id');
    }

    public function bank_transaction()
    {
        return $this->hasMany(BankTransaction::class, 'user_id', 'id');
    }

    public function payment()
    {
        return $this->hasMany(Payment::class, 'user_id', 'id');
    }

    public function expense_category()
    {
        return $this->hasMany(ExpenseCategory::class, 'user_id', 'id');
    }

    public function expense()
    {
        return $this->hasMany(Expense::class, 'user_id', 'id');
    }

    public function investor()
    {
        return $this->hasMany(Investor::class, 'user_id', 'id');
    }

    public function investor_ledger()
    {
        return $this->hasMany(InvestorLedger::class, 'user_id', 'id');
    }

    public function invest()
    {
        return $this->hasMany(InvestHistory::class, 'user_id', 'id');
    }

    public function courier_payment()
    {
        return $this->hasMany(CourierPayment::class, 'user_id', 'id');
    }
}
