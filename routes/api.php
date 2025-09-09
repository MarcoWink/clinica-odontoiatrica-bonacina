<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes for Dental Clinic Management System
|--------------------------------------------------------------------------
*/

// Public authentication routes
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected authentication routes
Route::middleware('auth:sanctum')->group(function () {
    // Authentication management
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/logout-all', [AuthController::class, 'logoutAll']);
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);
    Route::post('/auth/toggle-2fa', [AuthController::class, 'toggleTwoFactor']);

    // Verify email requirement for medical data access
    Route::middleware('verified')->group(function () {
        
        // All authenticated and verified users can access these endpoints
        // Role-based restrictions will be implemented at controller level if needed
        
        // Patient management routes
        Route::get('/patients', function () {
            return response()->json(['message' => 'Patient list - implementation needed']);
        });
        
        Route::post('/patients', function () {
            return response()->json(['message' => 'Create patient - implementation needed']);
        });

        // Document management routes
        Route::get('/documents', function () {
            return response()->json(['message' => 'Document list - implementation needed']);
        });
        
        Route::post('/documents', function () {
            return response()->json(['message' => 'Upload document - implementation needed']);
        });

        // Appointment management routes
        Route::get('/appointments', function () {
            return response()->json(['message' => 'Appointment list - implementation needed']);
        });
        
        Route::post('/appointments', function () {
            return response()->json(['message' => 'Create appointment - implementation needed']);
        });

        // Communication routes
        Route::post('/communications/whatsapp', function () {
            return response()->json(['message' => 'Send WhatsApp - implementation needed']);
        });
        
        Route::post('/communications/reminder', function () {
            return response()->json(['message' => 'Send reminder - implementation needed']);
        });

        // Lab communication routes
        Route::post('/lab/send-scan', function () {
            return response()->json(['message' => 'Send scan to lab - implementation needed']);
        });

        // Admin routes - only for admin role
        Route::middleware('role:admin')->group(function () {
            Route::get('/admin/users', function () {
                return response()->json(['message' => 'User management - implementation needed']);
            });
            
            Route::get('/admin/audit-logs', function () {
                return response()->json(['message' => 'Audit logs - implementation needed']);
            });
        });
    });

    // Basic user info (no email verification required)
    Route::get('/user', function (Request $request) {
        return response()->json([
            'user' => $request->user()->load('roles.permissions'),
            'email_verified' => $request->user()->hasVerifiedEmail(),
        ]);
    });
});
