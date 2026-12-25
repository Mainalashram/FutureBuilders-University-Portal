{{-- The details of a person, the same on the page for a new account and on the account page. --}}
{{-- بيانات الشخص، وهي نفسها في صفحة الحساب الجديد وفي صفحة حسابي --}}
@props(['user' => null])
<div class="row">
    <div class="col-sm-6"><x-field name="name" :label="__('site.auth.name')" :value="$user?->name" maxlength="100" autocomplete="given-name" required /></div>
    <div class="col-sm-6"><x-field name="surname" :label="__('site.auth.surname')" :value="$user?->surname" maxlength="100" autocomplete="family-name" required /></div>
</div>
<x-field name="email" type="email" :label="__('site.auth.email')" :value="$user?->email" autocomplete="email" required />
{{ $slot }}
<div class="row">
    <div class="col-sm-6"><x-field name="birth_date" type="date" :label="__('site.auth.birth_date')" :value="$user?->birth_date?->format('Y-m-d')" autocomplete="bday" min="1900-01-02" :max="today()->subDay()->toDateString()" /></div>
    <div class="col-sm-6"><x-field name="nationality" :label="__('site.auth.nationality')" :value="$user?->nationality" maxlength="60" /></div>
</div>
<x-choice name="gender" :label="__('site.auth.gender')" :value="$user?->gender?->value" :options="__('site.auth.genders')" :empty="__('site.auth.no_answer')" />
