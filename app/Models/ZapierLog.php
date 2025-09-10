<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class ZapierLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_id',
        'event_type',
        'direction',
        'webhook_url',
        'payload',
        'response',
        'status',
        'error_message',
        'retries',
        'response_time',
        'headers',
    ];

    protected $casts = [
        'payload' => 'array',
        'response' => 'array',
        'headers' => 'array',
        'retries' => 'integer',
        'response_time' => 'float',
    ];

    const DIRECTION_INCOMING = 'incoming';
    const DIRECTION_OUTGOING = 'outgoing';

    const STATUS_SUCCESS = 'success';
    const STATUS_FAILED = 'failed';
    const STATUS_PENDING = 'pending';
    const STATUS_RETRY = 'retry';

    /**
     * Scope for incoming webhooks
     */
    public function scopeIncoming($query)
    {
        return $query->where('direction', self::DIRECTION_INCOMING);
    }

    /**
     * Scope for outgoing webhooks
     */
    public function scopeOutgoing($query)
    {
        return $query->where('direction', self::DIRECTION_OUTGOING);
    }

    /**
     * Scope for successful operations
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', self::STATUS_SUCCESS);
    }

    /**
     * Scope for failed operations
     */
    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    /**
     * Scope for recent logs (last 24 hours)
     */
    public function scopeRecent($query)
    {
        return $query->where('created_at', '>=', now()->subDay());
    }

    /**
     * Get formatted payload for display
     */
    protected function formattedPayload(): Attribute
    {
        return Attribute::make(
            get: fn () => json_encode($this->payload, JSON_PRETTY_PRINT)
        );
    }

    /**
     * Get formatted response for display
     */
    protected function formattedResponse(): Attribute
    {
        return Attribute::make(
            get: fn () => json_encode($this->response, JSON_PRETTY_PRINT)
        );
    }

    /**
     * Check if operation was successful
     */
    public function isSuccessful(): bool
    {
        return $this->status === self::STATUS_SUCCESS;
    }

    /**
     * Check if operation failed
     */
    public function isFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    /**
     * Check if operation is pending
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if operation is being retried
     */
    public function isRetrying(): bool
    {
        return $this->status === self::STATUS_RETRY;
    }

    /**
     * Get success rate for a specific event type
     */
    public static function getSuccessRate(string $eventType = null): float
    {
        $query = static::query();
        
        if ($eventType) {
            $query->where('event_type', $eventType);
        }

        $total = $query->count();
        
        if ($total === 0) {
            return 100.0;
        }

        $successful = $query->where('status', self::STATUS_SUCCESS)->count();
        
        return round(($successful / $total) * 100, 2);
    }

    /**
     * Get average response time for successful operations
     */
    public static function getAverageResponseTime(string $eventType = null): float
    {
        $query = static::query()->where('status', self::STATUS_SUCCESS);
        
        if ($eventType) {
            $query->where('event_type', $eventType);
        }

        return round($query->avg('response_time') ?? 0, 3);
    }

    /**
     * Clean up old logs
     */
    public static function cleanup(int $daysToKeep = 30): int
    {
        return static::where('created_at', '<', now()->subDays($daysToKeep))->delete();
    }
}
