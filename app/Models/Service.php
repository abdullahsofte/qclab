<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
      use HasFactory, SoftDeletes;

    protected $connection = 'mysql';
    protected $fillable = [
        'title',
        'slug',
        'image',
        'category_id',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'sorting',
        'status',
    ];
    protected $appends = ['date_time'];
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
        return $this->belongsTo(ServiceCategory::class, 'category_id', 'id')
            ->where('status', 'Active');
    }
    public function contents()
    {
        return $this->hasMany(Description::class, 'data_id', 'id')
            ->where('reference_table', 'services')
            ->where('status', 'Active');
    }
 
    public function getDateTimeAttribute()
    {
        return dateTime($this->attributes['created_at']);
    }
    public function getImageAttribute($value)
    {
        return $value ? asset('storage/' . $value) : null;
    }
}
