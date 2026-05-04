<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStatus extends Model
{
    use HasFactory;
    
    protected $connection = 'mysql'; 


    protected $fillable = [
        'office_label',
        'seller_label',
        'customer_label',
        'bg_color',
        'font_color',
        'is_paid',
        'is_cash_on',
        'is_cancel',
        'is_delivered',
        'is_processing',
        'is_shipping',
        'show_for_seller',
        'status'
    ];
    
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = now();
        });


        static::updating(function ($model) {
            $model->updated_at = now();
        });
    }


}
