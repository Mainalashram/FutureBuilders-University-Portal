<?php

namespace App\Http\Controllers;

use App\Http\Requests\PersonRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(Request $request): View
    {
        return view('account.edit', ['user' => $request->user()]);
    }

    public function update(PersonRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()->route('account.edit')->with('status', __('site.account.saved'));
    }

    // Asks for the password once more: a computer that was left open is not enough to delete an account.
    // يطلب كلمة السر مرة أخرى، فلا يكفي حاسوب متروك مفتوحًا لحذف الحساب
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('deletion', ['password' => ['required', 'current_password']]);

        $user = $request->user();
        Auth::logout();
        $user->delete();

        return $this->leave($request, __('site.account.deleted'));
    }
}
