<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminUserRegisterController;//2025.01.08追加
use App\Http\Controllers\AdminUserLoginController;//2025.01.08追加
use App\Http\Controllers\ProductController;//2025.01.08追加
use App\Http\Controllers\GeneralUserController;//2025.01.08追加

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/adminUserRegister',[AdminUserRegisterController::class,'adminRegister']);
Route::post('/adminUserLogin',[AdminUserLoginController::class,'loginAdminUser']);
Route::post('/productCreate', [ProductController::class, 'createProduct']);
Route::post('/productEdit',[ProductController::class, 'editProduct']);
Route::get('/product/{id}',[ProductController::class, 'readProductById']);
Route::get('/productAllRead',[ProductController::class, 'readAllProducts']);
Route::post('/generalUserRegister',[GeneralUserController::class, 'generalUserRegister']);
Route::post('/generalUserLogin', [GeneralUserController::class, 'loginGeneralUser']);
//Route::get('/me', [GeneralUserController::class, 'me']);
Route::middleware('auth:sanctum')->get('/me', [GeneralUserController::class, 'me']);
