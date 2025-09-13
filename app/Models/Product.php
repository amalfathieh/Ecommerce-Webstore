<?php

namespace App\Models;

use App\Models\Scopes\StoreScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;
    //
    protected static function booted()
    {
        static::addGlobalScope('store', new StoreScope());
    }

    public function category(){
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function store(){
        return $this->belongsTo(Store::class, 'store_id', 'id');
    }

   /* public function tags()
    {
        return $this->belongsTo()
    }*/

    public function scopeActive(Builder $builder)
    {
        $builder->where('status', 'active');
    }

    //Accessors
    public function getImageUrlAttribute()
    {
        if (!$this->image){
            //رابط خارجي للصورة
            return "";
        }
        if (Str::startsWith($this->image, ['http://', 'https://'])){
            return $this->image;
        }
        return asset('storage/' . $this->image);
    }

    public function getSalePercentAttribute()
    {
        if (!$this->compare_price){
            return 0;
        }

//        return number_format(100 - (100 * $this->price / $this->compare_price), 1);
        return round(100 - (100 * $this->price / $this->compare_price), 1);
    }
}
