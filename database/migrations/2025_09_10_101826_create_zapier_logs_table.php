<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('zapier_logs', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_id')->unique()->index();
            $table->string('event_type');
            $table->enum('direction', ['incoming', 'outgoing']);
            $table->string('webhook_url')->nullable();
            $table->json('payload');
            $table->json('response')->nullable();
            $table->enum('status', ['success', 'failed', 'pending', 'retry']);
            $table->text('error_message')->nullable();
            $table->integer('retries')->default(0);
            $table->float('response_time')->nullable();
            $table->json('headers')->nullable();
            $table->timestamps();

            // Indexes for better query performance
            $table->index(['event_type', 'direction']);
            $table->index(['status', 'created_at']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zapier_logs');
    }
};
