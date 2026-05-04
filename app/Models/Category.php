<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $connection = 'mysql';

    protected $fillable = [
        'name',
        'slug',
        'image',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'tagline',
        'description',
        'parent_id',
        'type',
        'status',
        'created_at'
    ];

    protected $appends = ['url'];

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


    function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
    public function mainParent()
    {
        return $this->parent()->with('parent');
    }


    function childs()
    {
        return  $this->hasMany(Category::class, 'parent_id');
    }

    // Direct sub categories
    public function subcategories()
    {
        return $this->childs()->where('type', 'Sub');
    }

    // Subsub categories
    public function childCategories()
    {
        return $this->childs()->where('type', 'Child');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    } 
    public function subProducts()
{
    return $this->hasMany(Product::class, 'sub_category_id');
}

public function childProducts()
{
    return $this->hasMany(Product::class, 'child_category_id');
}


    function getUrlAttribute()
    {
        return route('dynamicUrl', ['slug' => $this->slug]);
    }

    public function getImageAttribute($value)
    {
        return (!is_null($value)) ? env("APP_URL") . '/public/storage/' . $value : "";
    }
}
