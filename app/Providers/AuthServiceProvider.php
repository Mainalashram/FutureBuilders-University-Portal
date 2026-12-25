<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    // Adding universities and articles and reading the messages is for administrators only.
    // إضافة الجامعات والمقالات وقراءة الرسائل للمدير فقط
    public function boot(): void
    {
        Gate::define('manage', fn (User $user) => $user->is_admin);

        // The e-mail for a new password is written in the language of the page where it was asked for.
        // تُكتب رسالة كلمة السر الجديدة بلغة الصفحة التي طُلبت منها
        ResetPassword::toMailUsing(fn (User $user, string $token) => (new MailMessage)
            ->subject(__('site.mail.subject'))
            ->view('emails.reset-password', [
                'name' => $user->name,
                'url' => route('password.reset', ['token' => $token, 'email' => $user->email]),
                'minutes' => config('auth.passwords.users.expire'),
            ]));
    }
}
