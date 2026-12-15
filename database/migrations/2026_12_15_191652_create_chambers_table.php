<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chambers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('doctor_profile_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name');
            $table->text('address');
            $table->string('google_maps_url', 2048)->nullable();
            $table->string('contact_number', 20)->nullable();
            $table->text('visiting_instructions')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chambers');
    }
};