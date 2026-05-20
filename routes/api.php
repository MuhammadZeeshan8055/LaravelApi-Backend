<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


route::get('v1/post',[PostController::class,'index']);
route::post('v1/post/store',[PostController::class,'store']);
route::post('v1/post/show/{id}',[PostController::class,'show']);
Route::put('v1/post/update/{post}', [PostController::class, 'update']);
route::delete('v1/post/delete/{id}',[PostController::class,'destroy']);
