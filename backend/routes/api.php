<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CoffeeItemController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ContactController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API Routes
Route::prefix('v1')->group(function () {
   // Route::post('/orders', [OrderController::class, 'store']);

    
    // Coffee Items
    Route::get('/coffee-items', [CoffeeItemController::class, 'index']);
    Route::get('/coffee-items/{coffeeItem}', [CoffeeItemController::class, 'show']);
    Route::get('/coffee-items/category/{category}', [CoffeeItemController::class, 'byCategory']);
    
    // Orders
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/customer/{email}', [OrderController::class, 'byCustomer']);
    
    // Contact
    Route::post('/contact', [ContactController::class, 'store']);
    Route::post('/newsletter/subscribe', [ContactController::class, 'subscribe']);
    Route::post('/newsletter/unsubscribe', [ContactController::class, 'unsubscribe']);
});

// Protected Admin Routes (you can add middleware here later)
Route::prefix('v1/admin')->group(function () {
    
    // Coffee Items Management
    Route::apiResource('coffee-items', CoffeeItemController::class)->except(['index', 'show']);
    Route::patch('/coffee-items/{coffeeItem}/toggle-availability', [CoffeeItemController::class, 'toggleAvailability']);
    
    // Orders Management
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel']);
    Route::get('/orders/statistics', [OrderController::class, 'statistics']);
    
    // Contact Messages Management
    Route::get('/contact-messages', [ContactController::class, 'index']);
    Route::get('/contact-messages/{contactMessage}', [ContactController::class, 'show']);
    Route::patch('/contact-messages/{contactMessage}/read', [ContactController::class, 'markAsRead']);
    Route::patch('/contact-messages/{contactMessage}/replied', [ContactController::class, 'markAsReplied']);
    Route::patch('/contact-messages/{contactMessage}/notes', [ContactController::class, 'addNotes']);
    Route::get('/contact-messages/statistics', [ContactController::class, 'statistics']);
    Route::get('/newsletter/statistics', [ContactController::class, 'newsletterStats']);
});

// Health Check Route
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toISOString(),
        'service' => 'Brew & Bean Coffee Shop API'
    ]);
});
