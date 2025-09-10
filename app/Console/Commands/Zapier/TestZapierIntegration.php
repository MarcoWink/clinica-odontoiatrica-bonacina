<?php

namespace App\Console\Commands\Zapier;

use App\Services\Zapier\ZapierService;
use App\Models\Patient;
use App\Models\Appointment;
use App\Events\Zapier\PatientCreated;
use App\Events\Zapier\AppointmentScheduled;
use Illuminate\Console\Command;

class TestZapierIntegration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zapier:test 
                            {--webhook=patient : Type of webhook to test (patient|appointment|event)}
                            {--url= : Custom webhook URL to test}
                            {--no-queue : Send webhook synchronously}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Zapier integration by sending sample webhooks or firing events';

    protected $zapierService;

    public function __construct(ZapierService $zapierService)
    {
        parent::__construct();
        $this->zapierService = $zapierService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔗 Testing Zapier Integration');
        $this->line('');

        // Check if Zapier is enabled
        if (!$this->zapierService->isEnabled()) {
            $this->error('❌ Zapier integration is disabled');
            $this->line('Enable it by setting ZAPIER_ENABLED=true in your .env file');
            return Command::FAILURE;
        }

        $this->info('✅ Zapier integration is enabled');

        // Check health status
        $health = $this->zapierService->getHealthStatus();
        $this->info("✅ Service authenticated: " . ($health['authenticated'] ? 'Yes' : 'No'));

        $webhookType = $this->option('webhook');
        
        switch ($webhookType) {
            case 'patient':
                return $this->testPatientWebhook();
            case 'appointment':
                return $this->testAppointmentWebhook();
            case 'event':
                return $this->testEvents();
            default:
                return $this->showMenu();
        }
    }

    protected function showMenu()
    {
        $this->line('');
        $choice = $this->choice('What would you like to test?', [
            'patient' => 'Send patient webhook',
            'appointment' => 'Send appointment webhook',
            'zapier' => 'Test verified Zapier endpoint',
            'event' => 'Fire Laravel events',
            'status' => 'Show status and stats',
            'config' => 'Test configuration',
        ]);

        switch ($choice) {
            case 'patient':
                return $this->testPatientWebhook();
            case 'appointment':
                return $this->testAppointmentWebhook();
            case 'zapier':
                return $this->testZapierEndpoint();
            case 'event':
                return $this->testEvents();
            case 'status':
                return $this->showStatus();
            case 'config':
                return $this->testConfiguration();
        }

        return Command::SUCCESS;
    }

    protected function testPatientWebhook()
    {
        $this->line('');
        $this->info('📤 Testing patient webhook...');

        $testData = [
            'id' => 999999,
            'first_name' => 'Test',
            'last_name' => 'Patient',
            'email' => 'test.patient@example.com',
            'phone' => '+1234567890',
            'date_of_birth' => '1990-01-01',
            'created_at' => now()->toISOString(),
            'updated_at' => now()->toISOString(),
        ];

        $customUrl = $this->option('url');
        if ($customUrl) {
            $this->line("Using custom URL: {$customUrl}");
            // Temporarily override webhook URL
            config(['zapier.webhooks.patient_created' => $customUrl]);
        }

        $result = $this->zapierService->sendOutgoing('patient_created', $testData);

        if ($result['success']) {
            $this->info('✅ Patient webhook sent successfully!');
            $this->line("Tracking ID: {$result['tracking_id']}");
            if (isset($result['queued']) && $result['queued']) {
                $this->line('📋 Webhook queued for async processing');
            }
        } else {
            $this->error('❌ Failed to send patient webhook');
            $this->line("Error: " . ($result['error'] ?? 'Unknown error'));
        }

        return Command::SUCCESS;
    }

    protected function testAppointmentWebhook()
    {
        $this->line('');
        $this->info('📤 Testing appointment webhook...');

        $testData = [
            'id' => 999999,
            'patient_id' => 999999,
            'date' => now()->addDays(7)->format('Y-m-d'),
            'time' => '10:00:00',
            'duration' => 60,
            'status' => 'scheduled',
            'notes' => 'Test appointment for Zapier integration',
            'created_at' => now()->toISOString(),
            'updated_at' => now()->toISOString(),
            'patient' => [
                'id' => 999999,
                'first_name' => 'Test',
                'last_name' => 'Patient',
                'email' => 'test.patient@example.com',
                'phone' => '+1234567890',
            ],
        ];

        $customUrl = $this->option('url');
        if ($customUrl) {
            $this->line("Using custom URL: {$customUrl}");
            config(['zapier.webhooks.appointment_scheduled' => $customUrl]);
        }

        $result = $this->zapierService->sendOutgoing('appointment_scheduled', $testData);

        if ($result['success']) {
            $this->info('✅ Appointment webhook sent successfully!');
            $this->line("Tracking ID: {$result['tracking_id']}");
            if (isset($result['queued']) && $result['queued']) {
                $this->line('📋 Webhook queued for async processing');
            }
        } else {
            $this->error('❌ Failed to send appointment webhook');
            $this->line("Error: " . ($result['error'] ?? 'Unknown error'));
        }

        return Command::SUCCESS;
    }

    protected function testZapierEndpoint()
    {
        $this->line('');
        $this->info('🎯 Testing verified Zapier endpoint...');

        $testData = [
            'name' => 'Test Laravel',
            'email' => 'test@example.com',
            'type' => 'appointment_created',
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'source' => 'laravel-clinic',
            'test_id' => uniqid('test_', true),
        ];

        $webhookUrl = config('zapier.webhooks.test_webhook');
        
        if (!$webhookUrl) {
            $this->error('❌ Test webhook URL not configured');
            $this->line('Set ZAPIER_TEST_WEBHOOK in your .env file');
            return Command::FAILURE;
        }

        $this->line("📡 Sending to: {$webhookUrl}");

        $result = $this->zapierService->sendOutgoing('test_webhook', $testData);

        if ($result['success']) {
            $this->info('✅ Test webhook sent successfully to verified Zapier endpoint!');
            $this->line("Tracking ID: {$result['tracking_id']}");
            if (isset($result['queued']) && $result['queued']) {
                $this->line('📋 Webhook queued for async processing');
            }
            
            $this->line('');
            $this->info('📋 Test Data Sent:');
            $this->table(['Field', 'Value'], [
                ['Name', $testData['name']],
                ['Email', $testData['email']],
                ['Type', $testData['type']],
                ['Timestamp', $testData['timestamp']],
                ['Test ID', $testData['test_id']],
            ]);
        } else {
            $this->error('❌ Failed to send test webhook');
            $this->line("Error: " . ($result['error'] ?? 'Unknown error'));
        }

        return Command::SUCCESS;
    }

    protected function testEvents()
    {
        $this->line('');
        $this->info('🎯 Testing Laravel events...');

        try {
            // Create test patient model (not saved to DB)
            $testPatient = new Patient([
                'id' => 999999,
                'first_name' => 'Test',
                'last_name' => 'EventPatient',
                'email' => 'test.event@example.com',
                'phone' => '+1234567890',
                'date_of_birth' => '1990-01-01',
            ]);
            $testPatient->exists = true;

            $this->line('Firing PatientCreated event...');
            event(new PatientCreated($testPatient));
            $this->info('✅ PatientCreated event fired');

            // Create test appointment model
            $testAppointment = new Appointment([
                'id' => 999999,
                'patient_id' => 999999,
                'date' => now()->addDays(7),
                'time' => '10:00:00',
                'duration' => 60,
                'status' => 'scheduled',
            ]);
            $testAppointment->exists = true;
            $testAppointment->setRelation('patient', $testPatient);

            $this->line('Firing AppointmentScheduled event...');
            event(new AppointmentScheduled($testAppointment));
            $this->info('✅ AppointmentScheduled event fired');

            $this->line('');
            $this->info('✅ All events fired successfully!');
            $this->line('Check your Zapier logs to see if webhooks were sent.');
            
        } catch (\Exception $e) {
            $this->error('❌ Failed to fire events');
            $this->line("Error: {$e->getMessage()}");
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    protected function showStatus()
    {
        $this->line('');
        $this->info('📊 Zapier Integration Status');
        $this->line('');

        try {
            $health = $this->zapierService->getHealthStatus();
            $stats = $this->zapierService->getStats();

            $this->table(['Property', 'Value'], [
                ['Enabled', $health['enabled'] ? '✅ Yes' : '❌ No'],
                ['Authenticated', $health['authenticated'] ? '✅ Yes' : '❌ No'],
                ['Total Logs', $stats['total_logs']],
                ['Success Rate', $stats['success_rate'] . '%'],
                ['Avg Response Time', $stats['avg_response_time'] . 'ms'],
                ['Recent Failures', $stats['recent_failures']],
            ]);

            $this->line('');
            $this->info('Last 24 hours:');
            $this->table(['Direction', 'Count'], [
                ['Incoming', $stats['last_24h']['incoming']],
                ['Outgoing', $stats['last_24h']['outgoing']],
                ['Successful', $stats['last_24h']['successful']],
                ['Failed', $stats['last_24h']['failed']],
            ]);

        } catch (\Exception $e) {
            $this->error('❌ Failed to get status');
            $this->line("Error: {$e->getMessage()}");
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    protected function testConfiguration()
    {
        $this->line('');
        $this->info('⚙️  Testing Configuration');
        $this->line('');

        $config = config('zapier');
        $issues = [];
        $recommendations = [];

        // Check enabled
        if (!$config['enabled']) {
            $issues[] = 'Zapier integration is disabled';
        }

        // Check authentication
        if (empty($config['auth']['validation_token'])) {
            $issues[] = 'No validation token configured';
            $recommendations[] = 'Set ZAPIER_VALIDATION_TOKEN in .env';
        }

        // Check webhook URLs
        $webhooks = array_filter($config['webhooks'] ?? []);
        if (empty($webhooks)) {
            $issues[] = 'No webhook URLs configured';
            $recommendations[] = 'Configure webhook URLs in .env (ZAPIER_*_WEBHOOK)';
        }

        // Check queue
        if ($config['queue']['enabled'] && empty($config['queue']['connection'])) {
            $issues[] = 'Queue enabled but no connection specified';
        }

        // Display results
        if (empty($issues)) {
            $this->info('✅ Configuration looks good!');
        } else {
            $this->warn('⚠️  Configuration issues found:');
            foreach ($issues as $issue) {
                $this->line("  • {$issue}");
            }
        }

        if (!empty($recommendations)) {
            $this->line('');
            $this->info('💡 Recommendations:');
            foreach ($recommendations as $rec) {
                $this->line("  • {$rec}");
            }
        }

        $this->line('');
        $this->table(['Setting', 'Value'], [
            ['Webhooks Configured', count($webhooks)],
            ['Queue Enabled', $config['queue']['enabled'] ? 'Yes' : 'No'],
            ['Rate Limiting', $config['security']['rate_limit']['enabled'] ? 'Yes' : 'No'],
            ['Log Channel', $config['logging']['channel']],
            ['Cleanup Days', $config['logging']['cleanup_days']],
            ['Environment', config('app.env')],
            ['Base URL', $this->zapierService->getBaseUrl()],
            ['Ngrok Enabled', env('NGROK_ENABLED', false) ? 'Yes' : 'No'],
        ]);

        // Show endpoint URLs
        $this->line('');
        $this->info('🔗 Webhook Endpoints:');
        $endpoints = $this->zapierService->getWebhookEndpoints();
        $this->table(['Endpoint', 'URL'], [
            ['Main Webhook', $endpoints['main_webhook']],
            ['Health Check', $endpoints['health_check']],
            ['Stats', $endpoints['stats']],
        ]);

        return Command::SUCCESS;
    }
}
