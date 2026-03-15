<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('imge')->nullable();
            $table->foreignId('admin_id')->constrained('admins');
            $table->foreignId('cat_id')->constrained('categories');
            $table->text('des');
            $table->date('date');
            $table->text('adress');
            $table->integer('phone');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
