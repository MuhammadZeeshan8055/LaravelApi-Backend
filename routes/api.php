<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


route::prefix('v1')->group(function () {
    // route::get('post', [PostController::class, 'index']);
    // route::post('post/store', [PostController::class, 'store']);
    // route::post('post/show/{id}', [PostController::class, 'show']);
    // Route::put('post/update/{post}', [PostController::class, 'update']);
    // route::delete('post/delete/{id}', [PostController::class, 'destroy']);

    route::resource('post', PostController::class);

});
