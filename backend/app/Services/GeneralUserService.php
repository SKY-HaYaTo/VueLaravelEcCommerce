<?php

namespace App\Services;

use Illuminate\Support\Facades\DB; // DBクラスを追加
use Throwable;// 追加
use Illuminate\Database\QueryException;// 追加
use PDOException;// 追加
use App\DTO\ServiceResult;// DTOクラスを追加
use Illuminate\Support\Facades\Log; // ログ処理追加
use App\Models\GeneralUserModel;// 一般ユーザーモデルクラスを追加

class GeneralUserService
{
    // 一般ユーザの登録処理
    public function registerGeneralUser(GeneralUserModel $generalUserModel): ServiceResult
    {
        try
        {
            DB::transaction(function () use($generalUserModel){
                $generalUserModel->save();
            });

            return new ServiceResult(
                true,
                '一般ユーザ登録成功',
                $generalUserModel->name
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

    // メールアドレスで一意の一般消費者情報を取得
    public function getGeneralUserByEmail(String $email): GeneralUserModel
    {
        return GeneralUserModel::where('email', $email)->firstOrFail();
    }
}