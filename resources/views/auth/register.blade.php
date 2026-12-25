<x-layout :title="__('site.auth.register')">
    <x-panel :title="__('site.auth.register')">
        <form action="{{ route('register') }}" method="post">
            @csrf
            <x-person-fields>
                <div class="row">
                    <div class="col-sm-6"><x-field name="password" type="password" :label="__('site.auth.password')" :hint="__('site.auth.password_hint')" minlength="8" autocomplete="new-password" required /></div>
                    <div class="col-sm-6"><x-field name="password_confirmation" type="password" :label="__('site.auth.password_again')" minlength="8" autocomplete="new-password" required /></div>
                </div>
            </x-person-fields>
            <button class="btn btn-warning" type="submit">{{ __('site.auth.create') }}</button>
        </form>
        <x-slot:foot><a href="{{ route('login') }}">{{ __('site.auth.back') }}</a></x-slot>
    </x-panel>
</x-layout>
