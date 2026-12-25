@props(['university'])
@if ($status = $university->registrationStatus())
    <span class="status status-{{ $status }}">{{ __("site.university.status.$status") }}</span>
@endif
