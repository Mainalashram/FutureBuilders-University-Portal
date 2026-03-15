<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emps', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('email');
            $table->text('pass');
            $table->text('adress');
            $table->integer('phone');
            $table->boolean('gender');
            $table->string('nation');
            $table->date('B_date');
            $table->foreignId('admin_id')->constrained('admins');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emps');
    }
};
