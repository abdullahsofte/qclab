<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStatusLog extends Model
{
    use HasFactory;

    protected $connection = 'mysql';


    protected $fillable = [
        'order_id',
        'order_status_id',
        'note',
        'track_url',
    ];

    protected $appends = [
        'date_time',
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

    public function statusInfo()
    {
        return $this->hasOne(OrderStatus::class, 'id', 'order_status_id');
    }
    public function getDateTimeAttribute()
    {
        return dateTime($this->attributes['created_at']);
    }

}
