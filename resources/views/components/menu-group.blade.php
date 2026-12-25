@props(['label', 'links', 'count' => 0])
<li class="nav-item dropdown">
    <button @class(['nav-link dropdown-toggle', 'active' => request()->routeIs(array_keys($links))]) type="button" data-bs-toggle="dropdown" aria-expanded="false">
        {{ $label }}
        @if ($count)
            <span class="badge text-bg-warning">{{ $count }}</span>
        @endif
    </button>
    <ul class="dropdown-menu">
        @foreach ($links as $route => $text)
            <li><a @class(['dropdown-item', 'active' => request()->routeIs($route)]) href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $text }}</a></li>
        @endforeach
    </ul>
</li>
