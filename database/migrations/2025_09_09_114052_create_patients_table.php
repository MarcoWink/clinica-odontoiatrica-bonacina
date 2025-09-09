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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('surname');
            $table->string('email')->unique();
            $table->string('phone');
            $table->date('date_of_birth');
            $table->text('address');
            $table->string('city');
            $table->string('postal_code');
            $table->string('tax_code')->unique();
            $table->text('medical_notes')->nullable();
            $table->text('allergies')->nullable();
            $table->boolean('first_visit_completed')->default(false);
            $table->date('last_visit_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
