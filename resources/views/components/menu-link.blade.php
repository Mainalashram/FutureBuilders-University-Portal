@props(['route'])
@php($here = request()->routeIs($route))
<li class="nav-item">
    <a @class(['nav-link', 'active' => $here]) href="{{ route($route) }}" @if ($here) aria-current="page" @endif>{{ $slot }}</a>
</li>
