<?php

namespace App\Providers;

use App\Models\Message;
use Illuminate\Foundation\Console\ServeCommand;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // "php artisan serve" hands only a few settings of the computer on to the site and compares their
        // names letter by letter. Windows writes these in another way: without the first the site does not
        // start, and without the last two no picture can be uploaded.
        // يمرّر أمر تشغيل الموقع بعض إعدادات الحاسوب فقط، ويقارن أسماءها حرفًا حرفًا
        // ويكتبها ويندوز بشكل مختلف: بدون الأول لا يبدأ الموقع، وبدون الأخيرين لا تُرفع أي صورة
        array_push(ServeCommand::$passthroughVariables, 'SystemRoot', 'Path', 'TEMP', 'TMP');
    }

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
