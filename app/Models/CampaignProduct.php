<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignProduct extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'campaign_category_id',
        'campaign_id',
        'product_id',
        'serial',
        'category_serial',
        'status',
        'discount_amount',
        'discount_percetange',
        'campaign_slug',
        'discount_type',
        'start_date',
        'end_date',
        'free_qty',
        'discount_qty',
        'discount_amount_type'
    ];

    public function campaign(){
        return $this->belongsTo(Campaign::class , 'campaign_id');
    }
    public function product(){
        return $this->belongsTo(Product::class , 'product_id');
    }
    public function user(){
        return $this->belongsTo(User::class , 'user_id');
    }
}
