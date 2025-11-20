<?php

use App\Http\Controllers\BrewController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'landing'])->name('landing');
Route::resource('brews', BrewController::class);
Route::resource('events', EventController::class)->except(['show']);

Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
Route::post('brews/{brew}/orders', [OrderController::class, 'store'])->name('brews.orders.store');
Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
