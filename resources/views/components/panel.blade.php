{{-- A form in a card with a grey head, like the first login page of the site. --}}
{{-- نموذج داخل بطاقة برأس رمادي، مثل صفحة الدخول الأولى في الموقع --}}
@props(['title', 'wide' => false])
<div @class(['container', 'panel', 'panel-wide' => $wide])>
    <div class="card">
        <div class="card-header"><h1>{{ $title }}</h1></div>
        <div class="card-body">
            @if ($errors->any())
                <p class="alert alert-danger" role="alert">{{ __('site.form.fix') }}</p>
            @endif
            {{ $slot }}
        </div>
        @isset($foot)
            <div class="card-footer">{{ $foot }}</div>
        @endisset
    </div>
</div>
