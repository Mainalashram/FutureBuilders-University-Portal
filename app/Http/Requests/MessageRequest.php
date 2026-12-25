<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MessageRequest extends FormRequest
{
    // The form is at the end of the home page: mistakes are shown there and not at the top.
    // النموذج في آخر الصفحة الرئيسية، لذلك تظهر الأخطاء عنده وليس في أعلى الصفحة
    protected $redirect = '/#contact';

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
        ];
    }
}
