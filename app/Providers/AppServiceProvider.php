<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\Zapier\PatientCreated;
use App\Events\Zapier\PatientUpdated;
use App\Events\Zapier\AppointmentScheduled;
use App\Events\Zapier\AppointmentConfirmed;
use App\Events\Zapier\ZapierEventReceived;
use App\Listeners\Zapier\SendToZapier;
use App\Listeners\Zapier\LogZapierActivity;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register Zapier event listeners
        $this->registerZapierEventListeners();
    }

    /**
     * Register Zapier event listeners
     */
    protected function registerZapierEventListeners(): void
    {
        // Listen to outgoing events (send to Zapier)
        Event::listen([
            PatientCreated::class,
            PatientUpdated::class,
            AppointmentScheduled::class,
            AppointmentConfirmed::class,
        ], SendToZapier::class);

        // Listen to all Zapier events for logging
        Event::listen([
            PatientCreated::class,
            PatientUpdated::class,
            AppointmentScheduled::class,
            AppointmentConfirmed::class,
            ZapierEventReceived::class,
        ], LogZapierActivity::class);
    }
}
