<?php

use App\Http\Controllers\SalesOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('sales-orders.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/sales-orders', [SalesOrderController::class, 'index'])
        ->name('sales-orders.index');
    Route::get('/sales-orders/create', [SalesOrderController::class, 'create'])
        ->name('sales-orders.create');
    Route::post('/sales-orders', [SalesOrderController::class, 'store'])
        ->name('sales-orders.store');
    Route::get('/sales-orders/{salesOrder}', [SalesOrderController::class, 'show'])
        ->name('sales-orders.show');
});

require __DIR__.'/auth.php';
