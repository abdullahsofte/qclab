<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemAttribute extends Model
{
    use HasFactory;

    protected $fillable = ['item_id', 'attribute', 'type', 'status'];

    protected $appends = ['item_attribute_with_type'];

    public function getItemAttributeWithTypeAttribute()
    {
        return '<strong>attribute:</strong>' . $this->attributes['attribute'] . ' <strong>type:</strong>' . $this->attributes['type'];
    }

    public function productAttribute()
        {
            return $this->hasOne(ProductAttribute::class, 'attribute_id', 'id');
        }
}
