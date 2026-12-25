{{-- One field of a form with its label, its hint and its mistake, tied together for screen readers. --}}
{{-- حقل واحد في النموذج مع اسمه وملاحظته وخطئه، مربوطة ببعضها لقارئ الشاشة --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'rows' => null, 'bag' => 'default', 'id' => null])
@php
    $id ??= $name;
    $mistake = $errors->getBag($bag)->first($name);
    $notes = trim(($hint ? "$id-hint " : '').($mistake ? "$id-mistake" : ''));
    $attributes = $attributes->class(['form-control', 'is-invalid' => $mistake])->merge(array_filter([
        'id' => $id,
        'name' => $name,
        'aria-describedby' => $notes,
        'aria-invalid' => $mistake ? 'true' : null,
        // Addresses and passwords are written from left to right in every language.
        // تُكتب العناوين وكلمات السر من اليسار إلى اليمين في كل اللغات
        'dir' => in_array($type, ['email', 'url', 'password'], true) ? 'ltr' : null,
    ]));
@endphp
<div class="mb-3">
    <label class="form-label" for="{{ $id }}">{{ $label }}@unless ($attributes->has('required')) <span class="optional">{{ __('site.form.optional') }}</span>@endunless</label>
    @if ($rows)
        <textarea rows="{{ $rows }}" {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @else
        <input type="{{ $type }}" @unless (in_array($type, ['password', 'file'], true)) value="{{ old($name, $value) }}" @endunless {{ $attributes }}>
    @endif
    @if ($hint)
        <div class="form-text" id="{{ $id }}-hint">{{ $hint }}</div>
    @endif
    @if ($mistake)
        <div class="invalid-feedback" id="{{ $id }}-mistake">{{ $mistake }}</div>
    @endif
</div>
