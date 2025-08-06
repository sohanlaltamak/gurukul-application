<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FormController;
use App\Http\Controllers\Api\TrackingController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\SyncController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\NotificationController;

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/driver/login', [DriverController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Forms
    Route::post('/forms/school', [FormController::class, 'submitSchoolForm']);
    Route::post('/forms/party', [FormController::class, 'submitPartyForm']);
    Route::get('/forms/my', [FormController::class, 'getMyForms']);
    Route::get('/forms/{formId}', [FormController::class, 'getFormDetails']);
    Route::get('/master/classes-subjects', [FormController::class, 'getClassesSubjects']);
    Route::get('/master/sample-books', [FormController::class, 'getSampleBooks']);

    // Tracking
    Route::post('/tracking/location', [TrackingController::class, 'updateLocation']);
    Route::post('/tracking/distance', [TrackingController::class, 'updateDistance']);
    Route::get('/tracking/my', [TrackingController::class, 'getMyTracking']);

    // Expenses
    Route::post('/expenses', [ExpenseController::class, 'submitExpense']);
    Route::get('/expenses/my', [ExpenseController::class, 'getMyExpenses']);
    Route::get('/expenses/{expenseId}', [ExpenseController::class, 'getExpenseDetails']);

    // Sync
    Route::get('/sync/master-data', [SyncController::class, 'getMasterData']);
    Route::get('/sync/app-version', [SyncController::class, 'checkAppVersion']);
    Route::post('/sync/upload-pending', [SyncController::class, 'uploadPendingData']);

    // Notifications
    Route::post('/notifications/update-token', [NotificationController::class, 'updateDeviceToken']);
});

// Driver routes
Route::prefix('driver')->group(function () {
    Route::post('/location', [DriverController::class, 'updateLocation']);
    Route::get('/available', [DriverController::class, 'getAvailableDrivers']);
});

// Admin notification routes (protected by admin auth)
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::post('/notifications/send', [NotificationController::class, 'sendNotification']);
});
