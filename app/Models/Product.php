<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Descriptor\Descriptor;

class Product extends Model
{
    use HasFactory;
    protected $connection = 'mysql';



    protected $fillable = [
        'category_id',
        'sub_category_id',
        'child_category_id',
        'brand_id',
        'item_id',
        'name',
        'slug',
        'thumbnail',
        'meta_title',
        'meta_key',
        'meta_description',
        'short_description',
        'is_special',
        'status',
        'updated_at'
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


    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function categoryOnOldId()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function subCategory()
    {
        return $this->belongsTo(Category::class, 'sub_category_id', 'id');
    }
    public function subCategoryOnOldId()
    {
        return $this->belongsTo(Category::class, 'sub_category_id', 'old_id');
    }
    public function childCategory()
    {
        return $this->belongsTo(Category::class, 'child_category_id', 'id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'id');
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function getThumbnailAttribute($value)
    {
        return (!is_null($value)) ? env("APP_URL") . '/public/storage/' . $value : "";
    }

    public function descriptions()
    {
        return $this->hasMany(Description::class, 'data_id', 'id')
            ->where('reference_table', 'products')
            ->where('type', 'description')
            ->where('status', 'Active')
            ->whereNull('deleted_at');
    }
    public function features()
    {
        return $this->hasMany(Description::class, 'data_id', 'id')
            ->where('reference_table', 'products')
            ->where('type', 'features')
            ->where('status', 'Active')
            ->whereNull('deleted_at');
    }
    public function specifications()
    {
        return $this->hasMany(Description::class, 'data_id', 'id')
            ->where('reference_table', 'products')
            ->where('type', 'specifications')
            ->where('status', 'Active')
            ->whereNull('deleted_at');
    }
    public function includes()
    {
        return $this->hasMany(Description::class, 'data_id', 'id')
            ->where('reference_table', 'products')
            ->where('type', 'includes')
            ->where('status', 'Active')
            ->whereNull('deleted_at');
    }
    public function accessories()
    {
        return $this->hasMany(Description::class, 'data_id', 'id')
            ->where('reference_table', 'products')
            ->where('type', 'accessories')
            ->where('status', 'Active')
            ->whereNull('deleted_at');
    }

    public function productImage()
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id');
    }


    public function itemAttributes()
    {
        return $this->hasMany(ItemAttribute::class, 'item_id', 'item_id')
            ->join('items', 'items.id', '=', 'item_attributes.item_id')
            ->select(DB::raw('item.id,item_attributes.id as attribute_id,item_attributes.*'));
    }
    public function productAttributes()
    {
        return $this->hasMany(ProductAttribute::class, 'product_id');
    }


    public function productRatting()
    {
        return $this->hasMany(ProductRating::class, 'product_id', 'id')
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->latest();
    }
}
