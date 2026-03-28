<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // ログ処理追加
use App\Services\AdminUserService;   // パスワード照合サービスクラスを追加
use App\Services\PasswordService;   // パスワード照合サービスクラスを追加
use App\Models\AdminUserModel;  // モデルクラスを追加
use Illuminate\Http\JsonResponse;// JSONクラスを追加
use App\DTO\ServiceResult;// DTOクラスを追加

/**
 * システム管理者のログインに関する処理
 */
class AdminUserLoginController extends Controller
{
    private AdminUserService $adminUserService; // システム管理者サービスをDI注入
    private PasswordService $passwordService; // パスワード照合サービスクラスをDI注入
    // コンストラクタ
    public function __construct(AdminUserService $adminUserService,PasswordService $passwordService)
    {
        $this->adminUserService = $adminUserService;
        $this->passwordService = $passwordService;
    }

    // システム管理者ログイン処理
    public function loginAdminUser(Request $request): JsonResponse
    {
        //Log::debug('email: ' . $request->input('email'));
        //Log::debug('password: ' . $request->input('password'));
        $email = $request->input('email');

        // システム管理者モデルクラスをnewする
        $adminUserModel = new AdminUserModel();
        // メールアドレスを使って一意のユーザ情報を取得
        $adminUserModel = $this->adminUserService->getAdminUserByEmail($email);
        Log::debug('一意の管理者ユーザーは:'. $adminUserModel);
        
        $rawPassword = $request->input('password'); // 生のパスワード
        $hashedPassword = $adminUserModel->password;    // ハッシュ化パスワード
        // パスワードの照合
        $comparePasswordResult = $this->passwordService->comparePassword($rawPassword, $hashedPassword);
        Log::debug('パスワードの照合結果:'. $comparePasswordResult);

        if (!$comparePasswordResult) {
            return response()->json(
                new ServiceResult(false, 'ログイン失敗'),
                401
            );
        }
        
        return response()->json(
            new ServiceResult(true, 'ログイン成功', [
                'user' => $adminUserModel
            ]),
            200
        );
    }
}
