<?php

namespace App\Events\Zapier;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ZapierEventReceived
{
    use Dispatchable, SerializesModels;

    public $payload;
    public $result;

    /**
     * Create a new event instance.
     */
    public function __construct(array $payload, array $result)
    {
        $this->payload = $payload;
        $this->result = $result;
    }
}
