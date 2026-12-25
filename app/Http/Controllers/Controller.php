<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    // Ends the session after a logout and keeps only the chosen language.
    // ينهي الجلسة بعد الخروج ويُبقي اللغة المختارة فقط
    protected function leave(Request $request, string $message): RedirectResponse
    {
        $locale = $request->session()->get('locale');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($locale) {
            $request->session()->put('locale', $locale);
        }

        return redirect()->route('home')->with('status', $message);
    }
}
