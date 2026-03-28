<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // ログ処理追加
use App\Services\PasswordService;// パスワードハッシュ化クラスを追加
use App\Models\AdminUserModel;// 管理者モデルクラスを追加
use App\Services\AdminUserService;// Serviceクラスを追加
use Illuminate\Http\JsonResponse;// JSONクラスを追加

class AdminUserRegisterController extends Controller
{
    private PasswordService $passwordService;   // パスワード処理をDI
    private AdminUserService $adminUserService; // DBアクセウ処理をDI

    // コンストラクタでDI（依存性注入）
    public function __construct(PasswordService $passwordService, AdminUserService $adminUserService)
    {
        $this->passwordService = $passwordService;
        $this->adminUserService = $adminUserService;
    }

    // 管理者ユーザの登録
    public function adminRegister(Request $request)
    {
        // リクエストデータの確認
        Log::info('Request data:', $request->all());

        // パスワードのハッシュ化
        $password = $request->input('password');
        $hashedPassword = $this->passwordService->hash($password);

        // AdminUserModelクラスに格納
        $adminUserModel = new AdminUserModel();
        /*
        $adminUserModel->setId($request->input('adminId'));
        $adminUserModel->setName($request->input('name'));
        $adminUserModel->setEmail($request->input('email'));
        $adminUserModel->setPassword($hashedPassword);

        // 管理者権限の条件分岐
        $is_admin_value = $request->input('is_admin');
        if($is_admin_value == '1'){
            $adminUserModel->setIsAdmin(true);
        }else{
            $adminUserModel->setIsAdmin(false);
        }
        */
        // 書き方その①
        $adminUserModel->id = $request->input('adminId');
        $adminUserModel->name = $request->input('name');
        $adminUserModel->email = $request->input('email');
        $adminUserModel->password = $hashedPassword;
        $adminUserModel->is_admin = $request->input('is_admin') == '1';

        // 書き方その②
        /*
        AdminUserModel::create([
            'id' => $request->input('adminId'),
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $hashedPassword,
            'is_admin' => $request->input('is_admin') == '1',
        ]);
        */

        // 書き方その③
        /*
        AdminUserModel::create([
            'id' => $request->adminId,
            'name' => $request->name,
            'email' => $request->email,
            'password' => $this->passwordService->hash($request->password),
            'is_admin' => (bool)$request->is_admin,
        ]);
        */
        Log::debug('モデルクラスadminUserModelの値は、：: ' . $adminUserModel);
        
        
        // ServiceクラスでDB登録
        $result = $this->adminUserService->registerAdminUser($adminUserModel);
        
        if($result->success){
            return response()->json([
                'message' => $result->message,
                'data' => $result->data,
            ],200);
        }
        Log::debug('$resultの値は、：: ' . $result);

        return response()->json([
            'message' => $result->message,
        ], 500);
    }
}
