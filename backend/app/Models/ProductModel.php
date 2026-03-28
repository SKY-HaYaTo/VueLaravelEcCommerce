<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'description',
        'image',
        'price'
    ];

    /**
     * 商品は複数のアイテムで使用される
     */
    public function items()
    {
        return $this->hasMany(ItemModel::class, 'product_id');
    }
}