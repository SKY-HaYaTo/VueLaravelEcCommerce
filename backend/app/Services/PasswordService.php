<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;

/**
 * パスワードのハッシュ化、照合するクラス
 */
class PasswordService
{
    /**
     * ハッシュ化
     */
    public function hash(string $password): string
    {
        return Hash::make($password);
    }

    /**
     * 照合（パスワードチェック）
     */
    public function comparePassword(string $rawPassword, string $hashedPassword): bool
    {
        return Hash::check($rawPassword, $hashedPassword);
    }
}