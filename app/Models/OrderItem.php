<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;
    
    protected $connection = 'mysql'; 

    protected $fillable = [
        'seller_id',
        'order_id',
        'stock_id',
        'quantity',
        'purchase_rate',
        'sell_rate',
        'sell_price',
        'discount_rate',
        'discount',
        'commission',
        'is_free',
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


    public function productInfo()
    {
        return $this->hasOne(Product::class);
    }

    public function sellerInfo()
    {
        return $this->hasOne(Customer::class);
    }
}
