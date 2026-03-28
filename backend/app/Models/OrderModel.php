<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderModel extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'customer_id',
        'total'
    ];

    /**
     * 注文は1人のユーザーに属する
     */
    public function customer()
    {
        return $this->belongsTo(GeneralUserModel::class, 'customer_id');
    }

    /**
     * 注文は複数のアイテムを持つ
     */
    public function items()
    {
        return $this->hasMany(ItemModel::class, 'order_id');
    }
}