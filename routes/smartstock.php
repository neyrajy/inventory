<?php

use App\Http\Controllers\Api\AuthenticateController;
use App\Http\Controllers\SmartStock\DashboardController;
use App\Http\Controllers\SmartStock\ItemController;
use App\Http\Controllers\SmartStock\StockMovementController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthenticateController::class, 'index'])->name('login');
Route::get('/register', [AuthenticateController::class, 'register'])->name('register.account');
Route::post('/create-account', [AuthenticateController::class, 'createAccount'])->name('create.account');
Route::post('/login', [AuthenticateController::class, 'authLogin'])->name('login');

Route::middleware(config('smartstock.middleware', ['web', 'auth']))
    ->prefix(config('smartstock.route_prefix', 'smartstock'))
    ->name('smartstock.')
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::resource('items', ItemController::class)->except(['destroy']);
        Route::delete('items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
        Route::post('items/{item}/receive', [StockMovementController::class, 'receive'])
            ->name('items.receive');
        Route::post('items/{item}/issue', [StockMovementController::class, 'issue'])
            ->name('items.issue');
    });
            // Route::get('/inventory-list', [ItemController::class, 'viewInventory'])->name('smartstock.items.index');