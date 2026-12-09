<?php

use App\Http\Controllers\CashierOrderController;
use App\Http\Controllers\CashierReceiptController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ManagerMenuController;
use App\Http\Controllers\ManagerReceiptController;
use App\Http\Controllers\ManagerStockController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', fn() => response()->json(['message' => 'API is Running!']));

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/menus', [MenuController::class, 'index']);
Route::get('/menus/{id}', [MenuController::class, 'show'])->whereNumber('id');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);


    // Khusus pelanggan
    Route::middleware('role:customer')->group(function () {
        Route::get('/cart', [CartController::class, 'show']);
        Route::post('/cart/items', [CartController::class, 'addItem']);
        Route::patch('/cart/items/{itemId}', [CartController::class, 'updateItem'])->whereNumber('itemId');
        Route::delete('/cart/items/{itemId}', [CartController::class, 'removeItem'])->whereNumber('itemId');
        Route::post('/orders', [OrderController::class, 'checkout']);
        Route::get('/orders', [OrderController::class, 'index']);
        Route::get('/orders/{id}', [OrderController::class, 'show'])->whereNumber('id');
        Route::patch('/orders/{id}/cancel', [OrderController::class, 'cancel'])->whereNumber('id');
        Route::post('/orders/{id}/payment', [PaymentController::class, 'pay'])->whereNumber('id');
        Route::get('/receipts', [ReceiptController::class, 'indexMine']);
        Route::get('/orders/{id}/receipt', [ReceiptController::class, 'showMine'])->whereNumber('id');
    });


    //Cashier
    Route::middleware('role:cashier')->prefix('cashier')->group(function () {
        Route::get('/orders', [CashierOrderController::class, 'index']);
        Route::get('/orders/{id}', [CashierOrderController::class, 'show'])->whereNumber('id');
        Route::post('/orders/{id}/confirm', [CashierOrderController::class, 'confirm'])->whereNumber('id');
        Route::post('/orders/{id}/complete', [CashierOrderController::class, 'complete'])->whereNumber('id');
        Route::get('/receipts', [CashierReceiptController::class, 'index']);
        Route::get('/receipts/{id}', [CashierReceiptController::class, 'show'])->whereNumber('id');
    });
    
    //manager
    Route::middleware('role:manager')->prefix('manager')->group(function () {
        Route::get('/stock', [ManagerStockController::class, 'index']);
        Route::get('/stock-movements', [ManagerStockController::class, 'movements']);
        Route::post('/menus', [ManagerMenuController::class, 'store']);
        Route::put('/menus/{id}', [ManagerMenuController::class, 'update'])->whereNumber('id');
        Route::delete('/menus/{id}', [ManagerMenuController::class, 'destroy'])->whereNumber('id');
        Route::post('/menus/{id}/stock', [ManagerStockController::class, 'adjust'])->whereNumber('id');
        Route::get('/receipts', [ManagerReceiptController::class, 'index']);
        Route::get('/receipts/{id}', [ManagerReceiptController::class, 'show'])->whereNumber('id');
    });
});
