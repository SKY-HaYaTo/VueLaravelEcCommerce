<?php
namespace App\Services;
use App\Models\AdminUserModel; // 管理者ユーザモデルクラスを追加
use Illuminate\Support\Facades\DB; // DBクラスを追加
use Throwable;// 追加
use Illuminate\Database\QueryException;// 追加
use PDOException;// 追加
use App\DTO\ServiceResult;// DTOクラスを追加
use Illuminate\Support\Facades\Log; // ログ処理追加

class AdminUserService
{
    public function registerAdminUser(AdminUserModel $adminUserModel): ServiceResult
    {
        try{
            DB::transaction(function () use($adminUserModel){
                $adminUserModel->save();
            });

            return new ServiceResult(
                true,
                '登録成功',
                $adminUserModel->name
            );
        }catch(PDOException $e){
            $errorCode = $e->errorInfo[1] ?? null;

            // MariaDB / MySQL の場合の重複エラー：1062 = Duplicate entry（重複）
            if($errorCode == 1062){
                Log::debug('エラーコード', $errorCode);
                return new ServiceResult(
                    false,
                    'メールアドレスは既に登録されています'
                );
            }
            Log::debug('DB接続エラー', ['error' => $e->getMessage()]);
            // データアクセスエラー
            return new ServiceResult(
                false,
                'データベースに接続できません'
            );
        }catch(QueryException $e){
            Log::debug('DB接続エラー', ['error' => $e->getMessage()]);
            return new ServiceResult(
                false,
                'データ不正です'
            );
        }catch(Throwable $e){
            Log::debug('DB接続エラー', ['error' => $e->getMessage()]);
            return new ServiceResult(
                false,
                '予期せぬエラーが発生しました'
            );
        }
    }

    // メールアドレスを使って一意のユーザー情報を取得
    public function getAdminUserByEmail(String $email): AdminUserModel
    {
        $adminUserModel = new AdminUserModel();
        //$adminUserModel = AdminUserModel::where('email', $email)->firstOrFail(); // コレクションで返却したい場合
        //Log::debug('サービスクラスの取得したユーザは: ' . $adminUserModel);
        return AdminUserModel::where('email', $email)->firstOrFail();
    }
}