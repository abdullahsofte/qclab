<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $connection = 'mysql';


    protected $fillable=['name','description','status'];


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


    // public function getJsonFieldsAttribute($value)
    // {
    //     return json_decode($value);
    // }

    // public function setJsonFieldsAttribute($value)
    // {
    //     $this->attributes['json_fields'] = json_encode($value);
    // }

    public function itemAttributes()
    {
        return $this->hasMany(ItemAttribute::class,'item_id','id')->whereNull('deleted_at');
    }
}
