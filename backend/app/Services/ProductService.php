<?php

namespace App\Services;

use Illuminate\Http\Request;//追加
use App\Models\ProductModel; //商品モデルクラスを追加
use Illuminate\Support\Facades\DB; // DBクラスを追加
use Throwable;// 追加
use Illuminate\Database\QueryException;// 追加
use PDOException;// 追加
use App\DTO\ServiceResult;// DTOクラスを追加
use Illuminate\Support\Facades\Log; // ログ処理追加
use Illuminate\Database\Eloquent\Collection;    // コレクションクラスを追加
use Illuminate\Support\Facades\Storage; // ストレージリンクを追加

class ProductService
{
    // 商品の更新処理
    public function editProduct(ProductModel $productModel, Request $request): ServiceResult
    {
        try{
            DB::transaction(function () use($productModel, $request){
                // 基本情報更新
                $productModel->name = $request->name;
                $productModel->price = $request->price;
                $productModel->description = $request->description;
                
                // 画像が送られてきた場合
                if($request->hasFile('uploadImage')){
                    $file = $request->file('uploadImage');

                    // ① 古い画像を削除（存在する場合）
                    if($productModel->image && Storage::disk('public')->exists($productModel->image)){
                        Storage::disk('public')->delete($productModel->image);
                    }

                    // ② 新しい画像名（IDベースで上書き）
                    $imageName = $productModel->id . '.' . $file->extension();
                    // ③ 保存（上書き）
                    Storage::disk('public')->putFileAs('', $file, $imageName);
                    
                    // ④ DB更新
                    $productModel->image = $imageName;
                }
                // ③ 保存
                $productModel->save();
            });
            return new ServiceResult(
                true,
                '更新成功',
                $productModel->name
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
    
    // 対象の商品IDに紐づく商品情報を取得
    public function readProductById(int $id)
    {
        return $productModel = ProductModel::find($id);
    }

    // 対象の商品IDに紐づく商品情報を取得
    public function readAllProducts(): Collection
    {
        return ProductModel::all();
    }
}