<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // The fields that the registration form always had, and the mark of an administrator.
    // الحقول التي كانت في نموذج التسجيل من البداية، مع علامة المدير
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('surname')->default('');
            $table->date('birth_date')->nullable();
            $table->string('nationality', 60)->nullable();
            $table->string('gender', 10)->nullable();
            $table->boolean('is_admin')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['surname', 'birth_date', 'nationality', 'gender', 'is_admin']);
        });
    }
};
