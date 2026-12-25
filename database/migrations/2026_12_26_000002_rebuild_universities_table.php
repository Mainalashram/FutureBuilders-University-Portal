<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    // The first table kept the dates and the requirements as free text and had no place for the city or the type.
    // The new one is filled from it before the old one goes, so an installed copy loses nothing.
    // كان الجدول الأول يحفظ المواعيد والشروط كنص حر، وبلا مكان للمدينة أو لنوع الجامعة
    // يُملأ الجدول الجديد من القديم قبل حذفه، فلا تضيع بيانات أي نسخة مثبّتة
    public function up(): void
    {
        // Left over when an earlier try was interrupted.
        // بقايا محاولة سابقة انقطعت
        Schema::dropIfExists('universities_new');
        Schema::create('universities_new', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique('universities_slug_unique');
            $table->string('name', 150);
            $table->string('type', 10)->index('universities_type_index');
            $table->string('city', 60);
            $table->json('languages')->nullable();
            $table->text('details')->nullable();
            $table->string('logo')->nullable();
            $table->boolean('accepts_yos')->default(false);
            $table->boolean('accepts_sat')->default(false);
            $table->boolean('accepts_diploma')->default(false);
            $table->text('requirements')->nullable();
            $table->date('registration_starts_on')->nullable();
            $table->date('registration_ends_on')->nullable();
            $table->date('results_on')->nullable();
            $table->date('admission_on')->nullable();
            $table->unsignedSmallInteger('admission_within_hours')->nullable();
            $table->string('quota_link', 500)->nullable();
            $table->string('fees_link', 500)->nullable();
            $table->string('certificates_link', 500)->nullable();
            $table->string('registration_link', 500)->nullable();
            $table->timestamps();
        });

        foreach (DB::table('universities')->orderBy('id')->get() as $old) {
            // The old form asked for the name and all details in one field: the first line is the name.
            // كان النموذج القديم يطلب الاسم وكل التفاصيل في حقل واحد، والسطر الأول هو الاسم
            $lines = preg_split('/\R/u', trim($old->university_name), 2);
            $name = Str::limit($lines[0], 147);

            DB::table('universities_new')->insert([
                'id' => $old->id,
                'slug' => (Str::slug($name) ?: 'university')."-$old->id",
                'name' => $name,
                'type' => 'state',
                'city' => '-',
                'languages' => '[]',
                'details' => trim(($lines[1] ?? '')."\n\n".$old->start_of_registration) ?: null,
                'logo' => $old->logo ? "images/$old->logo" : null,
                'requirements' => $old->registration_requirements,
                'quota_link' => $old->seat_link,
                'fees_link' => $old->tuition_fee_link,
                'certificates_link' => $old->required_certificates_link,
                'registration_link' => $old->registration_link,
                'created_at' => $old->created_at,
                'updated_at' => $old->updated_at,
            ]);
        }

        Schema::drop('universities');
        Schema::rename('universities_new', 'universities');
    }

    // The way back keeps the old columns, what the old table had no place for is lost.
    // الرجوع يعيد الأعمدة القديمة، وما لم يكن له مكان فيها يضيع
    public function down(): void
    {
        Schema::dropIfExists('universities_old');
        Schema::create('universities_old', function (Blueprint $table) {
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

        foreach (DB::table('universities')->orderBy('id')->get() as $new) {
            DB::table('universities_old')->insert([
                'id' => $new->id,
                'logo' => $new->logo ? basename($new->logo) : null,
                'university_name' => $new->name,
                'start_of_registration' => Str::limit((string) $new->registration_starts_on, 250),
                'registration_requirements' => Str::limit((string) $new->requirements, 250),
                'seat_link' => Str::limit((string) $new->quota_link, 250) ?: null,
                'tuition_fee_link' => Str::limit((string) $new->fees_link, 250) ?: null,
                'required_certificates_link' => Str::limit((string) $new->certificates_link, 250) ?: null,
                'registration_link' => Str::limit((string) $new->registration_link, 250) ?: null,
                'created_at' => $new->created_at,
                'updated_at' => $new->updated_at,
            ]);
        }

        Schema::drop('universities');
        Schema::rename('universities_old', 'universities');
    }
};
