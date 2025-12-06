<?php

use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\NutritionController;
use App\Http\Controllers\admin\OrthoController;
use App\Http\Controllers\admin\StoreController;
use App\Http\Controllers\asmin\MpesaController;
use App\Http\Controllers\AuthenticationController;
use App\Models\Ortho;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('authenticate', [AuthenticationController::class, 'authenticate']);
Route::get('logout', [AuthenticationController::class, 'logout']);

//Route::get('/user', function (Request $request) {
  //  return $request->user();
// })->middleware('auth:sanctum');


Route::group(['middleware' => ['auth:sanctum']], function(){


    Route::get('dashboard', [DashboardController::class], 'index');
    
     
});



Route::get('nutrition',          [NutritionController::class, 'index']);
Route::post('nutrition',         [NutritionController::class, 'store']);
Route::get('nutrition/{id}',     [NutritionController::class, 'show']);
Route::put('nutrition/{id}',     [NutritionController::class, 'update']);
Route::delete('nutrition/{id}',  [NutritionController::class, 'destroy']);


Route::get('ortho', [OrthoController::class, 'index']);
Route::post('ortho', [OrthoController::class, 'store']);
Route::get('ortho/{id}', [OrthoController::class, 'show']);
Route::put('ortho/{id}', [OrthoController::class, 'update']);
Route::delete('ortho/{id}', [OrthoController::class, 'destroy']);


Route::get('store', [StoreController::class, 'index']);
Route::post('store', [StoreController::class, 'store']);
Route::get('store/{id}', [StoreController::class, 'show']);
Route::put('store/{id}', [StoreController::class, 'update']);
Route::delete('store/{id}', [StoreController::class, 'destroy']);


Route::post('/mpesa/pay',      [MpesaController::class, 'pay']);
Route::post('/mpesa/callback', [MpesaController::class, 'callback']);
Route::get('/mpesa/status/{checkoutId}', [MpesaController::class, 'status']);
