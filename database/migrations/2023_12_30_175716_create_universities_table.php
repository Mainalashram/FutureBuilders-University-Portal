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
        Schema::create('universities', function (Blueprint $table) {
            $table->id();
            $table->string('logo')->nullable();
            $table->string('university_name');
            $table->string('start_of_registration');
            $table->string('registration_requirements');
            $table->string('seat_link')->nullable();
            $table->string('tuition_fee_link')->nullable();
            $table->string('required_certificates_link')->nullable();
            $table->string('registration_link')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('universities');
    }
};
