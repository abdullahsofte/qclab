<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $connection = 'mysql';

    protected $fillable = [
        'order_no',
        'order_date',
        'customer_id',
        'address_id',
        'union_id',
        'product_price',
        'product_discount',
        'invoice_discount',
        'delivery_charge',
        'commission',
        'voucher_id',
        'is_bkash_paid',
        'is_online_paid',
        'is_cash_on',
        'is_address_printed',
        'is_invoice_printed',
        'is_delivered',
        'is_cancelled',
        'is_proccessing',
        'is_packing',
        'is_shipping',
        'status'
    ];

    protected $appends = ['total_amount'];

    protected static function boot()
    {
        parent::boot();


        // static::creating(function ($model) {
        //     $model->created_at = now();
        //     $model->order_no = strtotime(now()->format("Y-m-d H:i:s")) . uniqid();
        //     $model->order_date = now()->format("Y-m-d H:i:s");
        // });


        // static::updating(function ($model) {
        //     $model->updated_at = now();
        // });
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->created_at = now();
            $model->order_date = now()->format("Y-m-d H:i:s");
        });

        static::created(function ($model) {
            // Now the ID is available
            $model->order_no = 'O' . str_pad($model->id, 6, '0', STR_PAD_LEFT);
            $model->saveQuietly(); // Avoid triggering update events again
        });

        static::updating(function ($model) {
            $model->updated_at = now();
        });
    }



    public function orderItems()
    {
        return $this->hasMany(OrderItem::class)
            ->leftJoin('view_stock_infos', 'view_stock_infos.stock_id', '=', 'order_items.stock_id')
            ->leftJoin('products', 'products.id', '=', 'view_stock_infos.product_id')
            ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
            ->select([
                'order_items.*',
                'products.name as product_name',
                'brands.name as brand_name'
            ]);
    }

    public function customerInfo()
    {
        return $this->hasOne(Customer::class, 'id', 'customer_id');
    }
    public function deliveryAddress()
    {
        return $this->hasOne(CustomerAddress::class, 'id', 'address_id');
    }
    public function deliveryAreaInfo()
    {
        return $this->hasOne(ViewDeliveryArea::class, 'union_id', 'union_id');
    }

    public function lastStatus()
    {
        return $this->hasOne(OrderStatusLog::class, 'order_id', 'id')
            ->leftJoin('order_statuses', 'order_status_logs.order_status_id', '=', 'order_statuses.id')
            ->orderBy('order_status_logs.id', 'desc')
            ->where('order_status_logs.status', 'Active');
    }

    public function getAllStatusLogs()
    {
        return $this->hasMany(OrderStatusLog::class, 'order_id', 'id')
            ->leftJoin('order_statuses', 'order_status_logs.order_status_id', '=', 'order_statuses.id')
            ->whereNull('order_status_logs.deleted_at')
            ->where('order_status_logs.status', 'Active')
            ->orderBy('order_status_logs.id', 'desc');
    }

    public function getOrderDateAttribute($value)
    {
        return (!is_null($value)) ? dateTime($value) : '';
    }


    public function getTotalAmountAttribute()
    {
        return (($this->attributes['product_price'] ?? 0) + ($this->attributes['delivery_charge'] ?? 0) - ($this->attributes['product_discount'] ?? 0) - ($this->attributes['invoice_discount'] ?? 0));
    }
    public function setOrderNoAttribute($value)
    {
        $this->attributes['order_no'] = strtoupper($value);
    }
}
