<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemModel extends Model
{
    protected $table = 'items';

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price'
    ];

    /**
     * アイテムは注文に属する
     */
    public function order()
    {
        return $this->belongsTo(OrderModel::class, 'order_id');
    }

    /**
     * アイテムは商品に属する
     */
    public function product()
    {
        return $this->belongsTo(ProductModel::class, 'product_id');
    }
}