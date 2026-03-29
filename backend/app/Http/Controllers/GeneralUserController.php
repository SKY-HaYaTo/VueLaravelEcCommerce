<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // ログ処理追加
use App\Services\PasswordService;// パスワードハッシュ化クラスを追加
use App\Models\GeneralUserModel;// 一般ユーザーモデルクラスを追加
use App\Services\GeneralUserService; // 一般ユーザサービスクラスを追加
use Illuminate\Support\Facades\Auth;    // Auth認証を追加

class GeneralUserController extends Controller
{
    private PasswordService $passwordService;   // パスワードサービスをDI
    private GeneralUserService $generalUserService; //一般ユーザサービスをDI

    // コンストラクタ
    public function __construct(PasswordService $passwordService, GeneralUserService $generalUserService)
    {
        $this->passwordService = $passwordService;
        $this->generalUserService = $generalUserService;
    }
    // 一般ユーザーを登録する処理
    public function generalUserRegister(Request $request)
    {
        Log::info('一般ユーザーのリクエスト情報は:', $request->all());
        $name = $request->input('name');
        $email = $request->input('email');

        $password = $request->input('password');
        // パスワードのハッシュ化
        $password = $password;
        $hashedPassword = $this->passwordService->hash($password);
        Log::debug('一般ユーザーのハッシュ化PWは:'. $hashedPassword);

        // 一般ユーザのモデルクラスをnewする
        $generalUserModel = new GeneralUserModel();
        $generalUserModel->name = $name;
        $generalUserModel->email = $email;
        $generalUserModel->password = $hashedPassword;
        $generalUserModel->role = null;
        $generalUserModel->balance = 0;

        // 一般ユーザのServiveクラスでDB処理
        $result = $this->generalUserService->registerGeneralUser($generalUserModel);

        if($result->success){
            return response()->json([
                'message' => $result->message,
                'data' => $result->data,
            ]);
        }

        return response()->json([
            'message'=>$result->message,
        ],500);
    }

    // 一般ユーザのログイン処理
    public function loginGeneralUser(Request $request)
    {
        Log::info('一般ユーザーのリクエスト情報は:', $request->all());
        $email = $request->input('email');
        $password = $request->input('password');

        // 一般消費者モデルクラスからemailのキーを使ってデータを取得する
        $generalUser = $this->generalUserService->getGeneralUserByEmail($email);
        
        if(!$generalUser){
            return response()->json([
                'message' => 'ユーザなし'
            ], 404);
        }

        if(!password_verify($password, $generalUser->password)){
            return response()->json(['message' => 'ログイン失敗'], 401);
        }
        Log::debug('78行目');
        // ログイン状態をセッションに保存
        //Auth::login($generalUser);
        Log::debug('81行目');
        // セッションID再生成（セキュリティ対策）
        //$request->session()->regenerate();
        Log::debug('84行目');
        // ログイン成功後
        $token = $generalUser->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'ログイン成功',
            'user' => $generalUser->name,
            'status' => 201
        ]);
        
        /*
        $hashedPassword = $generalUser->password;
        // パスワードの照合
        $comparePasswordResult = $this->passwordService->comparePassword($password, $hashedPassword);
        Log::debug('一般ユーザーのPW照合結果は:'. $comparePasswordResult);
        if(!$comparePasswordResult){
            return response()->json(
                [
                    'message'=>'ログイン失敗',
                    'status'=>500
                ],500
            );
        }

        return response()->json([
            'message'=>'ログイン成功',
            'data'=>$generalUser->name,
            'status'=>200
        ],200);
        */
    }
    
    // ログイン状態確認
    public function me(Request $request)
    {
        return response()->json([
            'user' => Auth::user()
        ]);
    }

    // ログアウト
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['message' => 'ログアウト']);
    }
}
