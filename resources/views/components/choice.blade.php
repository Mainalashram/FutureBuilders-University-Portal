{{-- A list with one answer. --}}
{{-- قائمة يُختار منها جواب واحد --}}
@props(['name', 'label', 'options', 'value' => null, 'empty' => null, 'hint' => null])
@php
    $mistake = $errors->first($name);
    $notes = trim(($hint ? "$name-hint " : '').($mistake ? "$name-mistake" : ''));
@endphp
<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }}@if ($empty) <span class="optional">{{ __('site.form.optional') }}</span>@endif</label>
    <select id="{{ $name }}" name="{{ $name }}" @class(['form-select', 'is-invalid' => $mistake]) @if ($notes) aria-describedby="{{ $notes }}" @endif @if ($mistake) aria-invalid="true" @endif>
        @if ($empty)
            <option value="">{{ $empty }}</option>
        @endif
        @foreach ($options as $key => $text)
            <option value="{{ $key }}" @selected((string) old($name, $value) === (string) $key)>{{ $text }}</option>
        @endforeach
    </select>
    @if ($hint)
        <div class="form-text" id="{{ $name }}-hint">{{ $hint }}</div>
    @endif
    @if ($mistake)
        <div class="invalid-feedback" id="{{ $name }}-mistake">{{ $mistake }}</div>
    @endif
</div>
