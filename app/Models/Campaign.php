<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'campaign_name',
        'campaign_slug',
        'img',
        'start_date',
        'end_date',
        'discount_type',
        'discount_amount',
        'free_delivery',
        'status',
        'branch_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function campaignProduct()
    {
        return $this->hasMany(CampaignProduct::class);
    }
}
