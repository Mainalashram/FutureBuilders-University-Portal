<x-layout :title="__('site.auth.login')">
    <x-panel :title="__('site.auth.login')">
        <form action="{{ route('login') }}" method="post">
            @csrf
            <x-field name="email" type="email" :label="__('site.auth.email')" autocomplete="username" autofocus required />
            <x-field name="password" type="password" :label="__('site.auth.password')" autocomplete="current-password" required />
            <div class="mb-3">
                <x-tick name="remember" :label="__('site.auth.remember')" />
            </div>
            <button class="btn btn-warning" type="submit">{{ __('site.auth.login') }}</button>
        </form>
        <x-slot:foot>
            <a href="{{ route('password.request') }}">{{ __('site.auth.forgot') }}</a>
            <a href="{{ route('register') }}">{{ __('site.auth.register') }}</a>
        </x-slot>
    </x-panel>
</x-layout>
