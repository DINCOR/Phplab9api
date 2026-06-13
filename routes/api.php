<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkLogController;

Route::get('work-logs/tasks', [WorkLogController::class, 'tasks']);
Route::apiResource('work-logs', WorkLogController::class);

Route::controller(ProductController::class)->
prefix('products')->group(function () {
    Route::get('', 'index')->name('products.index') ;
    Route::get('{product}', 'show')->name('products.show') ;
    Route::post('', 'store')->name('products.store') ;
    Route::post('{product}/review', 'review')->name('products.review.store') ;
});
