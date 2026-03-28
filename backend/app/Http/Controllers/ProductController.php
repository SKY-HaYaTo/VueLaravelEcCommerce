<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // ログ処理追加
use Illuminate\Support\Facades\Storage; // ストレージリンクを追加
use App\Models\ProductModel;// 商品(Product)モデルクラスを追加
use App\Services\ProductService;    //商品のサービスクラスを追加

class ProductController extends Controller
{
    private ProductService $productService;// 商品サービスクラスをDI注入

    // コンストラクタ
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    // 商品を登録する処理
    public function createProduct(Request $request)
    {
        // 商品(Product)モデルをnewする
        $productModel = new ProductModel();
        $productModel->name = $request->productName;
        $productModel->price = $request->productPrice;
        $productModel->description = $request->productDescription;

        // 先に保存（ID取得のため）
        $productModel->save();

        // ファイル処理
        if($request->hasFile('image')){
            $file = $request->file('image');

            $imageName = $productModel->id . '.' . $file->extension();

            Storage::disk('public')->putFileAs(
                '',
                $file,
                $imageName
            );
            // DBに保存
            $productModel->image = $imageName;
            $productModel->save();
        }
        
        return response()->json([
            'message' => 'OK'
        ]);
    }

    // 商品を更新する処理
    public function editProduct(Request $request)
    {
        Log::debug('リクエストデータは、: ' , $request->all());
        $product = ProductModel::find($request->id);

        if(!$product){
            return response()->json(['message' =>'商品が存在しません。'],404);
        }

        // Productサービスクラスで商品の更新
        $result = $this->productService->editProduct($product,$request);
        
        return response()->json([
            'message' =>$result->message,
            'data' => $product->name
        ], $result->success ? 200 : 500);
    }

    // 対象IDに紐づく商品を取得する処理
    public function readProductById(Request $request)
    {
        $productId = $request->id;
        Log::debug('商品のID値は、: ' . $productId);
        $productModel = new ProductModel();
        $productModel = $this->productService->readProductById($productId);
        Log::debug('取得した対象の商品は、：: ' . $productModel);
        if($productModel == null){
            return response()->json([
                'message'=>'商品データはありませんでした。',
                'data'=>$productModel
            ]);
        }

        return response()->json([
            'message'=>'商品データ取得',
            'data'=>$productModel
        ]);
    }

    // 全商品データを取得する処理
    public function readAllProducts()
    {
        $productModel = $this->productService->readAllProducts();
        Log::debug('全件の商品、：: ' . $productModel);
        // まだ登録されていない場合の処理
        if($productModel == null){
            return response()->json([
                'message'=>'登録商品無し',
                'data'=>$productModel
            ]);
        }
        return response()->json([
            'message'=>'商品一覧取得成功',
            'data'=>$productModel
        ]);
    }

}
