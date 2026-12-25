<?php

namespace App\Http\Requests;

use App\Enums\Gender;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

// The details of a person, the same for a new account and for a change on the account page.
// بيانات الشخص، وهي نفسها عند إنشاء الحساب وعند تعديله
class PersonRequest extends FormRequest
{
    // One address belongs to one account, no matter how it is written.
    // العنوان الواحد لحساب واحد مهما كانت طريقة كتابته
    protected function prepareForValidation(): void
    {
        $this->merge(['email' => Str::lower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'surname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($this->user())],
            'birth_date' => ['nullable', 'date', 'after:1900-01-01', 'before:today'],
            'nationality' => ['nullable', 'string', 'max:60'],
            'gender' => ['nullable', new Enum(Gender::class)],
        ];
    }
}
