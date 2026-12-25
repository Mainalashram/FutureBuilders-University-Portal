<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    // Sends the link by e-mail. The answer never says whether the address has an account.
    // يرسل الرابط بالبريد، والجواب لا يكشف إن كان للعنوان حساب
    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        Password::sendResetLink($request->validate(['email' => ['required', 'string', 'email']]));

        return back()->with('status', __('site.auth.link_sent', ['minutes' => config('auth.passwords.users.expire')]));
    }
}
