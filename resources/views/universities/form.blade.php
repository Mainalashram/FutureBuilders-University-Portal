@php
    use App\Enums\UniversityType;
    use App\Models\University;

    $title = __($university->exists ? 'site.university.edit' : 'site.university.new');
@endphp
<x-layout :title="$title">
    <x-panel :title="$title" wide>
        <form action="{{ $university->exists ? route('universities.update', $university) : route('universities.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            @if ($university->exists)
                @method('put')
            @endif

            <x-field name="name" :label="__('site.university.name')" :value="$university->name" maxlength="150" required />
            <div class="row">
                <div class="col-md-6">
                    <x-choice name="type" :label="__('site.university.type')" :value="$university->type?->value"
                        :options="collect(UniversityType::cases())->mapWithKeys(fn ($type) => [$type->value => __('site.university.types.'.$type->value)])" />
                </div>
                <div class="col-md-6">
                    <x-field name="city" :label="__('site.university.city')" :value="$university->city" maxlength="60" list="cities" required />
                    <datalist id="cities">
                        @foreach (array_keys(__('cities')) as $city)
                            <option value="{{ $city }}"></option>
                        @endforeach
                    </datalist>
                </div>
            </div>
            <x-field name="logo" type="file" :label="__('site.university.logo')" :hint="trim(__('site.university.logo_hint').' '.($university->logo ? __('site.university.logo_keep') : ''))" accept="image/png,image/jpeg,image/webp" />

            <div class="row">
                <fieldset class="col-md-6 mb-3">
                    <legend>{{ __('site.university.languages') }}</legend>
                    @foreach (University::LANGUAGES as $language)
                        <x-tick name="languages[]" :value="$language" :label="__('site.university.language_names.'.$language)" :checked="in_array($language, $university->languages ?? [], true)" />
                    @endforeach
                </fieldset>
                <fieldset class="col-md-6 mb-3">
                    <legend>{{ __('site.university.accepts') }}</legend>
                    @foreach (['yos', 'sat', 'diploma'] as $way)
                        <x-tick :name="'accepts_'.$way" :label="__('site.university.accepted.'.$way)" :checked="$university->{'accepts_'.$way}" />
                    @endforeach
                </fieldset>
            </div>
            <x-field name="requirements" :label="__('site.university.requirements')" :value="$university->requirements" rows="2" maxlength="1000" />

            <fieldset>
                <legend>{{ __('site.university.dates') }}</legend>
                <div class="row">
                    @foreach (University::DATES as $date)
                        <div class="col-sm-6">
                            <x-field :name="$date" type="date" :label="__('site.university.'.$date)" :value="$university->$date?->format('Y-m-d')" />
                        </div>
                    @endforeach
                    <div class="col-sm-6">
                        <x-field name="admission_within_hours" type="number" :label="__('site.university.admission_within_hours')" :value="$university->admission_within_hours" min="1" max="720" />
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>{{ __('site.university.links') }}</legend>
                @foreach (University::LINKS as $link)
                    <x-field :name="$link" type="url" :label="__('site.university.'.$link)" :value="$university->$link" maxlength="500" placeholder="https://" />
                @endforeach
            </fieldset>

            <x-field name="details" :label="__('site.university.details')" :value="$university->details" rows="5" maxlength="3000" />

            <button class="btn btn-warning" type="submit">{{ __('site.form.save') }}</button>
        </form>
    </x-panel>
</x-layout>
