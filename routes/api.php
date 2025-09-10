<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\ConsentFormController;
use App\Http\Controllers\Api\CommunicationController;
use App\Http\Controllers\Api\ZapierWebhookController;
use App\Http\Controllers\Api\ZapierTestController;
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
        Route::apiResource('patients', PatientController::class);

        // Appointment management routes
        Route::apiResource('appointments', AppointmentController::class);
        Route::post('/appointments/{appointment}/confirm', [AppointmentController::class, 'confirm']);

        // Consent form management routes
        Route::apiResource('consent-forms', ConsentFormController::class);

        // Communication routes
        Route::apiResource('communications', CommunicationController::class)->only(['index', 'store', 'show']);
        Route::post('/communications/whatsapp', function () {
            return response()->json(['message' => 'Send WhatsApp - implementation needed']);
        });
        
        Route::post('/communications/reminder', function () {
            return response()->json(['message' => 'Send reminder - implementation needed']);
        });

        // Document management routes (placeholder for future implementation)
        Route::get('/documents', function () {
            return response()->json(['message' => 'Document list - implementation needed']);
        });
        
        Route::post('/documents', function () {
            return response()->json(['message' => 'Upload document - implementation needed']);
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

/*
|--------------------------------------------------------------------------
| Zapier Integration Routes
|--------------------------------------------------------------------------
| Routes for Zapier webhook integration
*/

// Public Zapier webhook endpoints (no authentication required from Zapier)
Route::prefix('zapier')->group(function () {
    // Main webhook endpoint for receiving webhooks from Zapier
    Route::post('/webhook', [ZapierWebhookController::class, 'handleWebhook']);
    
    // Specific event webhook endpoints
    Route::post('/webhook/{eventType}', [ZapierWebhookController::class, 'handleEventWebhook']);
    
    // Health check endpoint for Zapier
    Route::get('/health', [ZapierWebhookController::class, 'healthCheck']);
    
    // Public stats endpoint (limited info)
    Route::get('/stats', [ZapierWebhookController::class, 'getStats']);
});

// Protected Zapier test and management endpoints
Route::middleware('auth:sanctum')->prefix('zapier')->group(function () {
    
    // Test endpoints for development and debugging
    Route::prefix('test')->group(function () {
        Route::get('/send-patient', [ZapierTestController::class, 'testSendPatient']);
        Route::get('/send-appointment', [ZapierTestController::class, 'testSendAppointment']);
        Route::get('/fire-events', [ZapierTestController::class, 'testFireEvents']);
        Route::get('/zapier-endpoint', [ZapierTestController::class, 'testZapierEndpoint']);
        Route::post('/receive', [ZapierTestController::class, 'testReceiveWebhook']);
        Route::get('/status', [ZapierTestController::class, 'getStatus']);
        Route::get('/configuration', [ZapierTestController::class, 'testConfiguration']);
    });
    
    // Management endpoints
    Route::get('/logs', [ZapierTestController::class, 'getLogs']);
    Route::post('/cleanup-logs', [ZapierTestController::class, 'cleanupLogs']);
});
