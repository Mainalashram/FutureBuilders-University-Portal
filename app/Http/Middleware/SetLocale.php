<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// The language that the visitor chose, otherwise the language of their browser, otherwise English.
// لغة اختارها الزائر، وإلا فلغة متصفحه، وإلا فالإنجليزية
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $languages = array_keys(config('app.locales'));
        $chosen = $request->session()->get('locale');

        app()->setLocale(in_array($chosen, $languages, true) ? $chosen : $request->getPreferredLanguage($languages));

        return $next($request);
    }
}
