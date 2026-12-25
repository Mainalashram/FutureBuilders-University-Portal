<?php

namespace App\Http\Requests;

use App\Enums\UniversityType;
use App\Models\University;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UniversityRequest extends FormRequest
{
    // A box without a tick is not sent at all by the browser.
    // لا يرسل المتصفح المربع الذي لم يُحدَّد
    protected function prepareForValidation(): void
    {
        $this->merge([
            'languages' => $this->input('languages', []),
            'accepts_yos' => $this->boolean('accepts_yos'),
            'accepts_sat' => $this->boolean('accepts_sat'),
            'accepts_diploma' => $this->boolean('accepts_diploma'),
        ]);
    }

    public function rules(): array
    {
        $link = ['nullable', 'string', 'url:http,https', 'max:500'];

        return [
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', new Enum(UniversityType::class)],
            'city' => ['required', 'string', 'max:60'],
            'languages' => ['array'],
            'languages.*' => [Rule::in(University::LANGUAGES)],
            'details' => ['nullable', 'string', 'max:3000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'accepts_yos' => ['boolean'],
            'accepts_sat' => ['boolean'],
            'accepts_diploma' => ['boolean'],
            'requirements' => ['nullable', 'string', 'max:1000'],
            'registration_starts_on' => ['nullable', 'date'],
            'registration_ends_on' => ['nullable', 'date', $this->notBefore('registration_starts_on')],
            'results_on' => ['nullable', 'date', $this->notBefore('registration_ends_on')],
            'admission_on' => ['nullable', 'date', $this->notBefore('results_on')],
            'admission_within_hours' => ['nullable', 'integer', 'between:1,720'],
            'quota_link' => $link,
            'fees_link' => $link,
            'certificates_link' => $link,
            'registration_link' => $link,
        ];
    }

    // What goes into the table, the uploaded picture as the place where it was saved.
    // ما يُحفظ في الجدول، والصورة المرفوعة يُحفظ مكانها
    public function details(): array
    {
        $details = $this->safe()->except('logo');

        if ($this->hasFile('logo')) {
            $details['logo'] = 'uploads/'.$this->file('logo')->store('logos', 'uploads');
        }

        return $details;
    }

    // Compares two dates only when both are there.
    // يقارن بين تاريخين فقط عندما يكون كلاهما مكتوبًا
    private function notBefore(string $field): mixed
    {
        return Rule::when($this->filled($field), "after_or_equal:$field");
    }
}
