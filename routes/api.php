<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DropletProductController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AwardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\MediaController;

/*
|--------------------------------------------------------------------------
| API Routes (v1)
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // ==========================================
    // 1. PUBLIC STOREFRONT ROUTES (Consumed by Next.js)
    // ==========================================
    Route::get('/home', [DashboardController::class, 'storefrontHome']);
    
    // Books API
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/{slug}', [BookController::class, 'show']);
    
    // Droplet.co Products API
    Route::get('/droplet/products', [DropletProductController::class, 'index']);
    Route::get('/droplet/products/{slug}', [DropletProductController::class, 'show']);
    
    // Academy Courses API
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{slug}', [CourseController::class, 'show']);
    
    // Web Magazine / Journal API
    Route::get('/magazine', [ArticleController::class, 'index']);
    Route::get('/magazine/{slug}', [ArticleController::class, 'show']);
    
    // Awards API
    Route::get('/awards', [AwardController::class, 'index']);
    Route::get('/awards/{year}', [AwardController::class, 'showByYear']);
    
    // Order Placement (Checkout)
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/track/{orderNumber}', [OrderController::class, 'trackOrder']);
    
    // Contact & Manuscript Submissions
    Route::post('/enquiries', [EnquiryController::class, 'store']);


    // ==========================================
    // 2. AUTHENTICATION ROUTES
    // ==========================================
    Route::post('/admin/login', [AuthController::class, 'login']);


    // ==========================================
    // 3. ADMIN CMS PROTECTED ROUTES (Sanctum / Token)
    // ==========================================
    Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::get('/dashboard', [DashboardController::class, 'stats']);

        // Books Management
        Route::apiResource('books', BookController::class)->except(['index', 'show']);
        Route::get('books', [BookController::class, 'adminIndex']);
        Route::patch('books/{id}/toggle-featured', [BookController::class, 'toggleFeatured']);
        Route::patch('books/{id}/toggle-bestseller', [BookController::class, 'toggleBestseller']);

        // Droplet Store Management
        Route::apiResource('droplet-products', DropletProductController::class)->except(['index', 'show']);
        Route::get('droplet-products', [DropletProductController::class, 'adminIndex']);

        // Courses Management
        Route::apiResource('courses', CourseController::class)->except(['index', 'show']);
        Route::get('courses', [CourseController::class, 'adminIndex']);

        // Magazine / Articles Management
        Route::apiResource('articles', ArticleController::class)->except(['index', 'show']);
        Route::get('articles', [ArticleController::class, 'adminIndex']);

        // Awards Management
        Route::apiResource('awards', AwardController::class)->except(['index', 'show']);
        Route::get('awards', [AwardController::class, 'adminIndex']);

        // Orders Management
        Route::get('orders', [OrderController::class, 'index']);
        Route::get('orders/{id}', [OrderController::class, 'show']);
        Route::patch('orders/{id}/status', [OrderController::class, 'updateStatus']);
        Route::delete('orders/{id}', [OrderController::class, 'destroy']);

        // Enquiries Inbox
        Route::get('enquiries', [EnquiryController::class, 'index']);
        Route::patch('enquiries/{id}/status', [EnquiryController::class, 'updateStatus']);
        Route::delete('enquiries/{id}', [EnquiryController::class, 'destroy']);

        // Media Upload
        Route::post('media/upload', [MediaController::class, 'upload']);
    });
});
