<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory;
    protected $fillable = [
        'name', 'parent_id', 'description', 'image','status', 'slug'
    ];

    public function products(){
        return $this->hasMany(Product::class, 'category_id');
    }

    public function parent(){
        //withDefault بترجع اوبجيت ديفولت اذا ما كان في علاقة يعني مافي اب لهاد الصنف رجع null صار يرجع - بدل
        return $this->belongsTo(Category::class, 'parent_id', 'id')
            ->withDefault([
                'name' => '-'
            ]);
    }

    public function children(){
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }

    public function scopeFilter(Builder $builder, $filter){

        $builder->when($filter['name'] ?? false, function($builder, $value) {
            $builder->where('name','Like', "%{$value}%");
        });
        $builder->when($filter['status'] ?? false, function($builder, $value) {
            $builder->where('status', $value);
        });
    }
    //عكس
//    protected $guarded =  ['name'];

}
