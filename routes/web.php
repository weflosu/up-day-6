<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::view('/auth', 'users.authorization')->name('auth');
Route::post('/auth', [\App\Http\Controllers\UserController::class, 'authpost']);
Route::view('/reg', 'users.registration')->name('reg');
Route::post('/reg', [\App\Http\Controllers\UserController::class, 'regPost']);

Route::middleware('auth')->group(function () {
    Route::get('/logout', [\App\Http\Controllers\UserController::class, 'logout'])->name('logout');

    Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'orders'])->name('orders');
    Route::get('/createorder', [\App\Http\Controllers\OrderController::class, 'createorderView'])->name('createorder');
    Route::post('/createorder', [\App\Http\Controllers\OrderController::class, 'createorderPost']);
    Route::post('/orders/{id}/review', [\App\Http\Controllers\OrderController::class, 'addReview'])->name('order.review');

    Route::post('/orders/{id}/update', [\App\Http\Controllers\OrderController::class, 'update'])->name('order.update');
    Route::post('/orders/{id}/delete', [\App\Http\Controllers\OrderController::class, 'delete'])->name('order.delete');

    Route::middleware('role')->group(function () {
        Route::get('/admin', [\App\Http\Controllers\OrderController::class, 'adminorders'])->name('admin');
        Route::post('/admin/status/{id}', [\App\Http\Controllers\OrderController::class, 'statusChange'])->name('admin.status.change');
    });

});
