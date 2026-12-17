<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('doctor_profile_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('chamber_id')
                ->constrained()
                ->restrictOnDelete();

            $table->date('appointment_date');

            $table->time('start_time');
            $table->time('end_time');

            $table->unsignedSmallInteger('slot_duration_minutes')
                ->default(5);

            $table->unsignedSmallInteger('capacity')
                ->default(10);

            $table->string('status', 20)->default('draft');

            $table->timestamp('published_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            $table->text('cancellation_reason')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['appointment_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_schedules');
    }
};