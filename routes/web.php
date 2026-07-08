<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConnecteursController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PayementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MarcherController;
Route::resource("Bazarhd", AuthController::class);
Route::resource("application", MarcherController::class);

Route::prefix('auth')->group(function () {
    Route::post('register',        [AuthController::class, 'register']);
    Route::post('login',           [AuthController::class, 'login']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password',  [AuthController::class, 'resetPassword']);
});

Route::get('category',                 [CategoryController::class, 'index']);
Route::get('shops',                      [ShopController::class,    'index']);
Route::get('shops/{shop}',               [ShopController::class,    'show']);
Route::get('shops/{shop}/products',      [ProductController::class, 'byShop']);
Route::get('products',                   [ProductController::class, 'index']);
Route::get('products/{product}',         [ProductController::class, 'show']);
Route::get('products/{product}/reviews', [ReviewController::class,  'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout',    [AuthController::class, 'logout']);
    Route::get ('auth/me',        [AuthController::class, 'me']);
    Route::get ('connecteurs',           [ConnecteursController::class, 'show']);
    Route::put ('connecteurs',           [ConnecteursController::class, 'update']);
    Route::put ('connecteurs/password',  [ConnecteursController::class, 'changePassword']);

    Route::middleware('role:seller')->group(function () {
        Route::get   ('my-shop',            [ShopController::class,     'myShop']);
        Route::put   ('my-shop',            [ShopController::class,     'update']);
        Route::post  ('products',           [ProductController::class,  'store']);
        Route::put   ('products/{product}', [ProductController::class,  'update']);
        Route::delete('products/{product}', [ProductController::class,  'destroy']);
        Route::get   ('dashboard',          [DashboardController::class,'index']);
        Route::get   ('dashboard/stock',    [DashboardController::class,'stock']);
    });

    Route::prefix('cart')->group(function () {
        Route::get   ('/',       [CartController::class, 'index']);
        Route::post  ('/',       [CartController::class, 'store']);
        Route::put   ('/{item}', [CartController::class, 'update']);
        Route::delete('/{item}', [CartController::class, 'destroy']);
        Route::delete('/',       [CartController::class, 'clear']);
    });

    Route::get ('orders',                 [OrderController::class, 'index']);
    Route::post('orders',                 [OrderController::class, 'store']);
    Route::get ('orders/{order}',         [OrderController::class, 'show']);
    Route::put ('orders/{order}/status',  [OrderController::class, 'updateStatus']);

    Route::post('payements/{order}/confirm', [PayementController::class, 'confirm']);

    Route::post  ('products/{product}/reviews', [ReviewController::class, 'store']);
    Route::delete('reviews/{review}',           [ReviewController::class, 'destroy']);

    Route::get ('messages',                     [MessageController::class, 'conversations']);
    Route::get ('messages/{conversation}',      [MessageController::class, 'show']);
    Route::post('messages',                     [MessageController::class, 'send']);
    Route::put ('messages/{conversation}/read', [MessageController::class, 'markRead']);

    Route::get   ('notifications',                     [NotificationController::class, 'index']);
    Route::put   ('notifications/read-all',            [NotificationController::class, 'markAllRead']);
    Route::put   ('notifications/{notification}/read', [NotificationController::class, 'markRead']);
    Route::delete('notifications/{notification}',      [NotificationController::class, 'destroy']);
});




