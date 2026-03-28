<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralUserModel extends Model
{
    protected $table = 'general_customers';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'balance'
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * 1人のユーザーは複数の注文を持つ
     */
    public function orders()
    {
        return $this->hasMany(OrderModel::class, 'customer_id');
    }
}