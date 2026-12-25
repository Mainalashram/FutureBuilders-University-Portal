{{-- A box to tick. After a mistake the form remembers what was ticked. --}}
{{-- مربع للتحديد، ويتذكر النموذج ما حُدّد فيه بعد الخطأ --}}
@props(['name', 'label', 'value' => '1', 'checked' => false])
@php
    $list = str_ends_with($name, '[]');
    $key = rtrim($name, '[]');
    $id = $list ? "$key-$value" : $key;
    if ($errors->any()) {
        $checked = $list ? in_array($value, (array) old($key, []), true) : (bool) old($key);
    }
@endphp
<div class="form-check">
    <input class="form-check-input" type="checkbox" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" @checked($checked)>
    <label class="form-check-label" for="{{ $id }}">{{ $label }}</label>
</div>
