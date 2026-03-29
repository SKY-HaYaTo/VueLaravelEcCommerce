<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable; // Auth認証を追加
use Laravel\Sanctum\HasApiTokens; // APIトークンを追加

class GeneralUserModel extends Authenticatable // (元)class GeneralUserModel extends Model
{
    use HasApiTokens;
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