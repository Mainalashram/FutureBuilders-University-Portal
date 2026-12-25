<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rules\Password;

class RegisterRequest extends PersonRequest
{
    public function rules(): array
    {
        return parent::rules() + ['password' => ['required', 'confirmed', Password::defaults()]];
    }
}
