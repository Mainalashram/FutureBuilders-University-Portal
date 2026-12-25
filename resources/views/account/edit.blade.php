<x-layout :title="__('site.account.title')">
    <div class="container panel">
        <h1 class="text-center">{{ __('site.account.title') }}</h1>

        <section class="card">
            <div class="card-header"><h2>{{ __('site.account.details') }}</h2></div>
            <form class="card-body" action="{{ route('account.update') }}" method="post">
                @csrf
                @method('patch')
                <x-person-fields :user="$user" />
                <button class="btn btn-warning" type="submit">{{ __('site.form.save') }}</button>
            </form>
        </section>

        <section class="card">
            <div class="card-header"><h2>{{ __('site.account.password') }}</h2></div>
            <form class="card-body" action="{{ route('password.update') }}" method="post">
                @csrf
                @method('put')
                <x-field name="current_password" type="password" bag="password" :label="__('site.account.current_password')" autocomplete="current-password" required />
                <x-field name="password" type="password" bag="password" :label="__('site.auth.new_password')" :hint="__('site.auth.password_hint')" minlength="8" autocomplete="new-password" required />
                <x-field name="password_confirmation" type="password" bag="password" :label="__('site.auth.password_again')" minlength="8" autocomplete="new-password" required />
                <button class="btn btn-warning" type="submit">{{ __('site.auth.save_password') }}</button>
            </form>
        </section>

        <section class="card">
            <div class="card-header"><h2>{{ __('site.account.delete') }}</h2></div>
            <form class="card-body" action="{{ route('account.destroy') }}" method="post" data-confirm="{{ __('site.account.delete_question') }}">
                @csrf
                @method('delete')
                <p>{{ __('site.account.delete_text') }}</p>
                <x-field name="password" id="deletion_password" type="password" bag="deletion" :label="__('site.auth.password')" autocomplete="current-password" required />
                <button class="btn btn-outline-danger" type="submit">{{ __('site.account.delete') }}</button>
            </form>
        </section>
    </div>
</x-layout>
