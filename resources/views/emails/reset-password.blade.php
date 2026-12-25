{{-- Programs that show e-mails know only simple HTML, so every style stands at its element. --}}
{{-- برامج البريد تفهم التنسيق البسيط فقط، لذلك يُكتب كل تنسيق داخل عنصره --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('site.mail.subject') }}</title>
</head>
<body style="margin:0;padding:24px;background:#f8f9fa;color:#212529;font:16px/1.7 'Segoe UI',Tahoma,Arial,sans-serif">
    <div style="max-width:520px;margin:0 auto;padding:28px;background:#ffffff;border:1px solid #dee2e6;border-radius:8px">
        <h1 style="margin:0 0 16px;color:#040070;font-size:22px">{{ __('site.name') }}</h1>
        <p>{{ __('site.mail.hello', ['name' => $name]) }}</p>
        <p>{{ __('site.mail.text') }}</p>
        <p style="margin:24px 0"><a href="{{ $url }}" style="display:inline-block;padding:10px 22px;background:#ffc107;color:#212529;border-radius:6px;text-decoration:none;font-weight:bold">{{ __('site.mail.button') }}</a></p>
        <p>{{ __('site.mail.valid', ['minutes' => $minutes]) }}</p>
        <p>{{ __('site.mail.ignore') }}</p>
        <p style="font-size:13px;color:#5c636a">{{ __('site.mail.copy') }}<br><span dir="ltr" style="word-break:break-all">{{ $url }}</span></p>
    </div>
</body>
</html>
