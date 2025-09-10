<?php

namespace App\Jobs;

use App\Models\ZapierLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class SendZapierWebhook implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public $tries = 3;
    public $backoff = [10, 30, 60]; // seconds

    protected $event;
    protected $data;
    protected $webhookUrl;
    protected $trackingId;

    /**
     * Create a new job instance.
     */
    public function __construct(string $event, array $data, string $webhookUrl, string $trackingId)
    {
        $this->event = $event;
        $this->data = $data;
        $this->webhookUrl = $webhookUrl;
        $this->trackingId = $trackingId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $startTime = microtime(true);

        try {
            // Find the log entry
            $logEntry = ZapierLog::where('tracking_id', $this->trackingId)->first();
            
            if (!$logEntry) {
                throw new Exception("Log entry not found for tracking ID: {$this->trackingId}");
            }

            // Update status to indicate we're processing
            $logEntry->update(['status' => ZapierLog::STATUS_RETRY]);

            // Prepare headers
            $headers = [
                'Content-Type' => 'application/json',
                'User-Agent' => config('zapier.http.user_agent', 'Laravel-Zapier-Integration/1.0'),
                'X-Zapier-Event' => $this->event,
                'X-Zapier-Tracking-ID' => $this->trackingId,
            ];

            // Add authentication header if configured
            if ($token = config('zapier.auth.validation_token')) {
                $headers['X-Zapier-Token'] = $token;
            }

            // Make the HTTP request
            $response = Http::withHeaders($headers)
                ->timeout(config('zapier.http.timeout', 30))
                ->post($this->webhookUrl, $this->data);

            $responseTime = (microtime(true) - $startTime) * 1000; // Convert to milliseconds

            if ($response->successful()) {
                // Update log entry with success
                $logEntry->update([
                    'status' => ZapierLog::STATUS_SUCCESS,
                    'response' => $response->json(),
                    'response_time' => $responseTime,
                    'headers' => $headers,
                    'retries' => $this->attempts() - 1,
                ]);

                Log::channel(config('zapier.logging.channel', 'zapier'))
                    ->info('Zapier webhook sent successfully', [
                        'tracking_id' => $this->trackingId,
                        'event' => $this->event,
                        'response_time' => $responseTime,
                        'attempts' => $this->attempts(),
                    ]);
            } else {
                throw new Exception("HTTP {$response->status()}: {$response->body()}");
            }

        } catch (Exception $e) {
            $responseTime = (microtime(true) - $startTime) * 1000;

            if (isset($logEntry)) {
                $logEntry->update([
                    'status' => $this->attempts() >= $this->tries ? ZapierLog::STATUS_FAILED : ZapierLog::STATUS_RETRY,
                    'error_message' => $e->getMessage(),
                    'response_time' => $responseTime,
                    'retries' => $this->attempts() - 1,
                ]);
            }

            Log::channel(config('zapier.logging.channel', 'zapier'))
                ->error('Zapier webhook failed', [
                    'tracking_id' => $this->trackingId,
                    'event' => $this->event,
                    'error' => $e->getMessage(),
                    'attempts' => $this->attempts(),
                    'will_retry' => $this->attempts() < $this->tries,
                ]);

            // Re-throw if we haven't exceeded max attempts
            if ($this->attempts() < $this->tries) {
                throw $e;
            }
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(Exception $exception): void
    {
        // Update log entry to mark as permanently failed
        $logEntry = ZapierLog::where('tracking_id', $this->trackingId)->first();
        
        if ($logEntry) {
            $logEntry->update([
                'status' => ZapierLog::STATUS_FAILED,
                'error_message' => $exception->getMessage(),
                'retries' => $this->tries,
            ]);
        }

        Log::channel(config('zapier.logging.channel', 'zapier'))
            ->error('Zapier webhook permanently failed', [
                'tracking_id' => $this->trackingId,
                'event' => $this->event,
                'error' => $exception->getMessage(),
                'final_attempt' => $this->tries,
            ]);
    }

    /**
     * Get the unique ID for the job.
     */
    public function uniqueId(): string
    {
        return $this->trackingId;
    }
}
