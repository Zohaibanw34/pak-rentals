<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\HandoverController;
use App\Http\Controllers\Api\ListingController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\WishlistController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/listings', [ListingController::class, 'index']);
Route::get('/listings/featured', [ListingController::class, 'featured']);
Route::get('/listings/{id}', [ListingController::class, 'show']);
Route::get('/listings/{id}/reviews', [ListingController::class, 'reviews']);
Route::get('/listings/{id}/availability', [ListingController::class, 'availability']);
Route::get('/reviews/latest', [ReviewController::class, 'latest']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);
    Route::put('/user', [AuthController::class, 'updateProfile']);
    Route::post('/user/photo', [AuthController::class, 'uploadPhoto']);

    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/notifications', [NotificationController::class, 'index']);

    Route::get('/my-listings', [ListingController::class, 'myListings']);
    Route::post('/listings', [ListingController::class, 'store']);
    Route::put('/listings/{id}', [ListingController::class, 'update']);
    Route::delete('/listings/{id}', [ListingController::class, 'destroy']);
    Route::post('/listings/{id}/availability', [ListingController::class, 'updateAvailability']);

    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::post('/wishlist/{id}', [WishlistController::class, 'toggle']);

    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
    Route::post('/bookings/{id}/approve', [BookingController::class, 'approve']);
    Route::post('/bookings/{id}/reject', [BookingController::class, 'reject']);
    Route::post('/bookings/{id}/pay', [BookingController::class, 'pay']);
    Route::post('/bookings/{id}/complete', [BookingController::class, 'complete']);

    Route::get('/bookings/{id}/handover', [HandoverController::class, 'index']);
    Route::post('/bookings/{id}/handover', [HandoverController::class, 'store']);
    Route::post('/bookings/{id}/finalize', [HandoverController::class, 'finalize']);

    Route::get('/conversations', [MessageController::class, 'conversations']);
    Route::get('/conversations/{listingId}/{userId}', [MessageController::class, 'thread']);
    Route::post('/messages', [MessageController::class, 'store']);
    Route::post('/messages/{id}/read', [MessageController::class, 'markRead']);
    Route::get('/messages/unread-count', [MessageController::class, 'unreadCount']);

    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::post('/reports', [ReportController::class, 'store']);

    Route::prefix('admin')->middleware('role:admin|moderator')->group(function () {
        Route::get('/stats', [AdminController::class, 'stats']);
        Route::get('/users', [AdminController::class, 'getUsers']);
        Route::post('/users/{id}/verify', [AdminController::class, 'toggleVerify']);
        Route::post('/users/{id}/role', [AdminController::class, 'setRole']);
        Route::post('/users/{id}/suspend', [AdminController::class, 'toggleSuspend']);

        Route::get('/listings', [AdminController::class, 'getListings']);
        Route::post('/listings/{id}/approve', [AdminController::class, 'approveListing']);
        Route::post('/listings/{id}/reject', [AdminController::class, 'rejectListing']);

        Route::get('/bookings', [AdminController::class, 'getBookings']);
        Route::post('/bookings/{id}/cancel', [AdminController::class, 'cancelBooking']);
        Route::post('/bookings/{id}/refund', [AdminController::class, 'refundBooking']);

        Route::get('/reports', [AdminController::class, 'getReports']);
        Route::post('/reports/{id}/status', [AdminController::class, 'updateReportStatus']);

        Route::get('/payouts', [AdminController::class, 'getPayouts']);
    });
});
