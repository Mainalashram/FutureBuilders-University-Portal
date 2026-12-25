@props(['university'])
@if ($university->logo)
    <img class="logo" src="{{ asset($university->logo) }}" alt="" width="150" height="150" loading="lazy">
@else
    {{-- Without a logo the first letter takes its place. --}}
    {{-- عند غياب الشعار يظهر أول حرف مكانه --}}
    <span class="logo logo-letter" aria-hidden="true">{{ mb_substr($university->name, 0, 1) }}</span>
@endif
