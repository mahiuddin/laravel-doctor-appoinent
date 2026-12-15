<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->restrictOnDelete();

            $table->string('professional_title')->nullable();
            $table->string('specialization')->nullable();
            $table->text('qualifications')->nullable();
            $table->unsignedSmallInteger('years_of_experience')->nullable();
            $table->string('bmdc_registration_number', 50)
                ->nullable()
                ->unique();

            $table->string('photo')->nullable();
            $table->text('professional_bio')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_profiles');
    }
};