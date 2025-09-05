<?php

use Illuminate\Support\Facades\Route;
use Osiset\ShopifyApp\Http\Middleware\VerifyShopify;

Route::get('/', function () {
    return view('welcome');
})->middleware(VerifyShopify::class)->name('home');
