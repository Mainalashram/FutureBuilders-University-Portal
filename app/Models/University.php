<?php

namespace App\Models;

use App\Enums\UniversityType;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class University extends Model
{
    use HasFactory, HasSlug;

    // Languages a university can teach in, their names are in the language files.
    // لغات التدريس الممكنة، وأسماؤها في ملفات الترجمة
    public const LANGUAGES = ['tr', 'en', 'ar', 'de', 'fr'];

    // The steps of an application in their order.
    // مواعيد التسجيل بترتيبها
    public const DATES = ['registration_starts_on', 'registration_ends_on', 'results_on', 'admission_on'];

    public const LINKS = ['quota_link', 'fees_link', 'certificates_link', 'registration_link'];

    protected $fillable = [
        'name', 'type', 'city', 'languages', 'details', 'logo',
        'accepts_yos', 'accepts_sat', 'accepts_diploma', 'requirements',
        'registration_starts_on', 'registration_ends_on', 'results_on', 'admission_on', 'admission_within_hours',
        'quota_link', 'fees_link', 'certificates_link', 'registration_link',
    ];

    protected $casts = [
        'type' => UniversityType::class,
        'languages' => 'array',
        'accepts_yos' => 'boolean',
        'accepts_sat' => 'boolean',
        'accepts_diploma' => 'boolean',
        'registration_starts_on' => 'date',
        'registration_ends_on' => 'date',
        'results_on' => 'date',
        'admission_on' => 'date',
        'admission_within_hours' => 'integer',
    ];

    protected static function booted(): void
    {
        // An uploaded logo goes together with its university, or when a new one takes its place.
        // يُحذف الشعار المرفوع مع جامعته أو عندما يحل شعار جديد مكانه
        static::deleted(fn (self $university) => self::removeUpload($university->logo));
        static::updated(function (self $university) {
            if ($university->wasChanged('logo')) {
                self::removeUpload($university->getOriginal('logo'));
            }
        });
    }

    protected function slugSource(): string
    {
        return $this->name;
    }

    // Exams and certificates that open the door to this university.
    // الامتحانات والشهادات التي تقبلها الجامعة
    public function accepted(): array
    {
        return array_keys(array_filter([
            'yos' => $this->accepts_yos,
            'sat' => $this->accepts_sat,
            'diploma' => $this->accepts_diploma,
        ]));
    }

    public function hasDates(): bool
    {
        return $this->admission_within_hours || array_filter(self::DATES, fn (string $date) => $this->$date);
    }

    // Whether the registration is still ahead, running or over. Without its dates nobody can tell.
    // هل التسجيل قادم أم جارٍ أم انتهى، ولا يمكن معرفة ذلك دون مواعيده
    public function registrationStatus(): ?string
    {
        return match (true) {
            $this->registration_ends_on?->lt(today()) => 'over',
            $this->registration_starts_on?->gt(today()) => 'soon',
            $this->registration_starts_on && $this->registration_ends_on => 'open',
            default => null,
        };
    }

    // The name of the city in the language of the page, when the language files know it.
    // اسم المدينة بلغة الصفحة إن وُجد في ملفات الترجمة
    public function cityName(): string
    {
        return Lang::has("cities.$this->city") ? __("cities.$this->city") : $this->city;
    }

    private static function removeUpload(?string $logo): void
    {
        // The logos that belong to the project itself are in another folder and are never removed.
        // شعارات المشروع نفسه في مجلد آخر ولا تُحذف أبدًا
        if ($logo && Str::startsWith($logo, 'uploads/')) {
            Storage::disk('uploads')->delete(Str::after($logo, 'uploads/'));
        }
    }
}
