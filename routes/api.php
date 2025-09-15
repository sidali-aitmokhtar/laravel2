<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('/user',UserController::class);

Route::apiResource('/comment',CommentController::class)->middleware('auth:sanctum');

// Route::get('/', [UserController::class,'send']);

// Route::post('/add',[UserController::class,'add']);

// Route::put('/up/{id}',[UserController::class,'update']);

// Route::delete('/delete/{id}',[CommentController::class,'del']);

// Route::delete('/dlt/{id}',[UserController::class,'d']);

Route::post('/register',[AuthController::class,'register']);

Route::post('/login',[AuthController::class,'login']);

Route::post('/logout',[AuthController::class,'logout'])->middleware('auth:sanctum');