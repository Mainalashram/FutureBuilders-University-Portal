<?php

namespace App\Http\Controllers;

use App\Http\Requests\MessageRequest;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(): View
    {
        return view('messages.index', ['messages' => Message::latest()->latest('id')->paginate(20)]);
    }

    public function store(MessageRequest $request): RedirectResponse
    {
        Message::create($request->safe(['name', 'email', 'subject']) + ['body' => $request->validated('message')]);

        return redirect('/#contact')->with('sent', __('site.contact.sent'));
    }

    // The mark can be set and taken away again.
    // يمكن وضع علامة القراءة ثم إزالتها
    public function update(Message $message): RedirectResponse
    {
        $message->forceFill(['read_at' => $message->read_at ? null : now()])->save();

        return back();
    }

    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        return back()->with('status', __('site.messages.deleted'));
    }
}
