<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuotationController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class);

Route::get('/orders/create', [OrderController::class, 'create'])
    ->name('orders.create');

Route::post('/orders/extract', [OrderController::class, 'extract'])
    ->name('orders.extract');

Route::get('/quotations', [QuotationController::class, 'index'])
    ->name('quotations.index');

Route::get('/quotations/{quotation}', [QuotationController::class, 'show'])
    ->name('quotations.show');

Route::get('/orders/manual', [OrderController::class, 'manualCreate'])
    ->name('orders.manual.create');

Route::post('/orders/manual', [OrderController::class, 'manualStore'])
    ->name('orders.manual.store');
