<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_slots', function (Blueprint $table) {
            $table->id();

            $table->foreignId('appointment_schedule_id')
                ->constrained()
                ->restrictOnDelete();

            $table->unsignedSmallInteger('serial_number');

            $table->time('start_time');
            $table->time('end_time');

            $table->string('status', 20)->default('available');

            $table->timestamp('reserved_until')->nullable();

            $table->timestamps();

            $table->unique(
                ['appointment_schedule_id', 'serial_number'],
                'schedule_serial_unique'
            );

            $table->unique(
                ['appointment_schedule_id', 'start_time'],
                'schedule_start_time_unique'
            );

            $table->index(['status', 'reserved_until']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_slots');
    }
};