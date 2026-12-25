<x-layout :title="__('site.auth.reset')">
    <x-panel :title="__('site.auth.reset')">
        <form action="{{ route('password.store') }}" method="post">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <x-field name="email" type="email" :label="__('site.auth.email')" :value="$email" autocomplete="username" required />
            <x-field name="password" type="password" :label="__('site.auth.new_password')" :hint="__('site.auth.password_hint')" minlength="8" autocomplete="new-password" autofocus required />
            <x-field name="password_confirmation" type="password" :label="__('site.auth.password_again')" minlength="8" autocomplete="new-password" required />
            <button class="btn btn-warning" type="submit">{{ __('site.auth.save_password') }}</button>
        </form>
        <x-slot:foot><a href="{{ route('password.request') }}">{{ __('site.auth.send_link') }}</a></x-slot>
    </x-panel>
</x-layout>
