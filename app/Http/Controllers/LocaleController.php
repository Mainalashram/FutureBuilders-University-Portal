<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    // Remembers the language and goes back to the page where the visitor was.
    // يحفظ اللغة ويعود إلى الصفحة التي كان الزائر فيها
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        $request->session()->put('locale', $locale);

        $root = url('/');
        $previous = (string) ($request->headers->get('referer') ?: $request->session()->previousUrl());
        $page = trim((string) parse_url(substr($previous, strlen($root)), PHP_URL_PATH), '/');

        // Only pages of this site. The page before can also be such a language address itself,
        // going back to it would never end.
        // صفحات هذا الموقع فقط، وقد تكون الصفحة السابقة عنوان لغة أيضًا
        // والعودة إليه لا تنتهي
        return ($previous === $root || str_starts_with($previous, "$root/")) && ! array_key_exists($page, config('app.locales'))
            ? redirect($previous)
            : redirect()->route('home');
    }
}
