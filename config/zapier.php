<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Zapier Integration Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Laravel-Zapier integration service
    |
    */

    'enabled' => env('ZAPIER_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Dynamic URL Configuration
    |--------------------------------------------------------------------------
    | Uses ngrok URL in local environment for external webhook testing
    */
    'base_url' => function() {
        $isLocal = env('APP_ENV') === 'local';
        $ngrokEnabled = env('NGROK_ENABLED', false);
        
        if ($isLocal && $ngrokEnabled && env('NGROK_URL')) {
            return env('NGROK_URL');
        }
        
        return env('APP_URL', 'http://localhost');
    },

    /*
    |--------------------------------------------------------------------------
    | Authentication
    |--------------------------------------------------------------------------
    */
    'auth' => [
        'validation_token' => env('ZAPIER_VALIDATION_TOKEN'),
        'required_headers' => ['X-Zapier-Token'],
        'signature_header' => 'X-Zapier-Signature',
    ],

    /*
    |--------------------------------------------------------------------------
    | Webhook URLs
    |--------------------------------------------------------------------------
    */
    'webhooks' => [
        'base_url' => env('ZAPIER_BASE_WEBHOOK_URL', 'https://hooks.zapier.com/hooks/catch/'),
        
        // Specific webhook endpoints for different events
        'patient_created' => env('ZAPIER_PATIENT_WEBHOOK'),
        'patient_updated' => env('ZAPIER_PATIENT_UPDATED_WEBHOOK'),
        'appointment_scheduled' => env('ZAPIER_APPOINTMENT_WEBHOOK'),
        'appointment_confirmed' => env('ZAPIER_APPOINTMENT_CONFIRMED_WEBHOOK'),
        'appointment_cancelled' => env('ZAPIER_APPOINTMENT_CANCELLED_WEBHOOK'),
        'consent_form_sent' => env('ZAPIER_CONSENT_WEBHOOK'),
        'consent_form_received' => env('ZAPIER_CONSENT_RECEIVED_WEBHOOK'),
        'reminder_sent' => env('ZAPIER_REMINDER_WEBHOOK'),
        'communication_sent' => env('ZAPIER_COMMUNICATION_WEBHOOK'),
        
        // Test endpoint (verified working)
        'test_webhook' => env('ZAPIER_TEST_WEBHOOK'),
    ],

    /*
    |--------------------------------------------------------------------------
    | HTTP Configuration
    |--------------------------------------------------------------------------
    */
    'http' => [
        'timeout' => env('ZAPIER_TIMEOUT', 30),
        'retry_attempts' => env('ZAPIER_RETRY_ATTEMPTS', 3),
        'retry_delay' => env('ZAPIER_RETRY_DELAY', 1000), // milliseconds
        'user_agent' => 'Laravel-Zapier-Integration/1.0',
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging Configuration
    |--------------------------------------------------------------------------
    */
    'logging' => [
        'channel' => env('ZAPIER_LOG_CHANNEL', 'zapier'),
        'level' => env('ZAPIER_LOG_LEVEL', 'info'),
        'log_payloads' => env('ZAPIER_LOG_PAYLOADS', true),
        'log_responses' => env('ZAPIER_LOG_RESPONSES', true),
        'cleanup_days' => env('ZAPIER_LOG_CLEANUP_DAYS', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue Configuration
    |--------------------------------------------------------------------------
    */
    'queue' => [
        'enabled' => env('ZAPIER_QUEUE_ENABLED', true),
        'connection' => env('ZAPIER_QUEUE_CONNECTION', 'default'),
        'queue_name' => env('ZAPIER_QUEUE_NAME', 'zapier'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Event Mapping
    |--------------------------------------------------------------------------
    | Maps Laravel events to Zapier webhook endpoints
    */
    'event_mapping' => [
        'App\Events\Zapier\PatientCreated' => 'patient_created',
        'App\Events\Zapier\PatientUpdated' => 'patient_updated',
        'App\Events\Zapier\AppointmentScheduled' => 'appointment_scheduled',
        'App\Events\Zapier\AppointmentConfirmed' => 'appointment_confirmed',
        'App\Events\Zapier\AppointmentCancelled' => 'appointment_cancelled',
        'App\Events\Zapier\ConsentFormSent' => 'consent_form_sent',
        'App\Events\Zapier\ConsentFormReceived' => 'consent_form_received',
        'App\Events\Zapier\ReminderSent' => 'reminder_sent',
        'App\Events\Zapier\CommunicationSent' => 'communication_sent',
    ],

    /*
    |--------------------------------------------------------------------------
    | Data Transformation Rules
    |--------------------------------------------------------------------------
    */
    'transformations' => [
        'patient' => [
            'include_fields' => [
                'id', 'first_name', 'last_name', 'email', 'phone', 
                'date_of_birth', 'created_at', 'updated_at'
            ],
            'exclude_fields' => [
                'password', 'remember_token', 'two_factor_secret'
            ],
            'date_format' => 'Y-m-d H:i:s',
            'timezone' => 'UTC',
        ],
        'appointment' => [
            'include_fields' => [
                'id', 'patient_id', 'date', 'time', 'duration', 
                'status', 'notes', 'created_at', 'updated_at'
            ],
            'exclude_fields' => [],
            'date_format' => 'Y-m-d H:i:s',
            'timezone' => 'UTC',
        ],
        'consent_form' => [
            'include_fields' => [
                'id', 'patient_id', 'type', 'status', 'signed_at', 
                'created_at', 'updated_at'
            ],
            'exclude_fields' => ['document_content'],
            'date_format' => 'Y-m-d H:i:s',
            'timezone' => 'UTC',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    */
    'security' => [
        'rate_limit' => [
            'enabled' => env('ZAPIER_RATE_LIMIT_ENABLED', true),
            'max_requests' => env('ZAPIER_RATE_LIMIT_REQUESTS', 100),
            'window_minutes' => env('ZAPIER_RATE_LIMIT_WINDOW', 60),
        ],
        'ip_whitelist' => env('ZAPIER_IP_WHITELIST', ''),
        'validate_signatures' => env('ZAPIER_VALIDATE_SIGNATURES', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Test Configuration
    |--------------------------------------------------------------------------
    */
    'testing' => [
        'enabled' => env('ZAPIER_TESTING_ENABLED', false),
        'mock_responses' => env('ZAPIER_MOCK_RESPONSES', false),
        'test_webhook_url' => env('ZAPIER_TEST_WEBHOOK_URL'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Feature Flags
    |--------------------------------------------------------------------------
    */
    'features' => [
        'incoming_webhooks' => env('ZAPIER_INCOMING_ENABLED', true),
        'outgoing_webhooks' => env('ZAPIER_OUTGOING_ENABLED', true),
        'auto_retry' => env('ZAPIER_AUTO_RETRY_ENABLED', true),
        'batch_sending' => env('ZAPIER_BATCH_SENDING_ENABLED', false),
    ],
];
