<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SmartStock\DashboardController;
use App\Http\Controllers\SmartStock\ItemController;
use App\Http\Controllers\SmartStock\StockMovementController;

Route::middleware(config('smartstock.middleware', ['web', 'auth']))
    ->prefix(config('smartstock.route_prefix', 'smartstock'))
    ->name('smartstock.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('items', ItemController::class)->except(['destroy']);
        Route::delete('items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
        Route::post('items/{item}/receive', [StockMovementController::class, 'receive'])
            ->name('items.receive');
        Route::post('items/{item}/issue', [StockMovementController::class, 'issue'])
            ->name('items.issue');
    });
            // Route::get('/inventory-list', [ItemController::class, 'viewInventory'])->name('smartstock.items.index');