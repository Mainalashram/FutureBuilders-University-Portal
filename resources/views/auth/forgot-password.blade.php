<x-layout :title="__('site.auth.reset')">
    <x-panel :title="__('site.auth.reset')">
        <p>{{ __('site.auth.forgot_text') }}</p>
        <form action="{{ route('password.email') }}" method="post">
            @csrf
            <x-field name="email" type="email" :label="__('site.auth.email')" autocomplete="email" autofocus required />
            <button class="btn btn-warning" type="submit">{{ __('site.auth.send_link') }}</button>
        </form>
        <x-slot:foot><a href="{{ route('login') }}">{{ __('site.auth.back') }}</a></x-slot>
    </x-panel>
</x-layout>
