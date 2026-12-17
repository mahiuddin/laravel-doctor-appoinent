<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_change_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('consultation_fee_id')
                ->constrained()
                ->restrictOnDelete();

            $table->unsignedBigInteger('previous_amount')->nullable();

            $table->unsignedBigInteger('new_amount');

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_change_logs');
    }
};