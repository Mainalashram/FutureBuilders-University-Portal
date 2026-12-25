<?php

namespace App\Providers;

use App\Models\Message;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Paginator::defaultView('pagination');

        // The number beside "Messages" in the menu, asked for only when an administrator looks.
        // الرقم بجانب الرسائل في القائمة، ولا يُحسب إلا عندما يكون المدير هو الزائر
        View::composer('components.layout', fn ($view) => $view->with(
            'unread', Gate::allows('manage') ? Message::unread()->count() : 0
        ));
    }
}
