<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryDashboardController;

Route::get('/', function () {
    return redirect()->route('purchases.index');
});

Route::get('/purchases', [InventoryDashboardController::class, 'purchases'])->name('purchases.index');
Route::post('/purchases', [InventoryDashboardController::class, 'storePurchase'])->name('purchases.store');

Route::post('/sales/{purchase}', [InventoryDashboardController::class, 'storeSaleForPurchase'])->name('sales.storeForPurchase');
Route::get('/sales', [InventoryDashboardController::class, 'sales'])->name('sales.index');
