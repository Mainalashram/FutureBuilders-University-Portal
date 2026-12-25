@if ($paginator->hasPages())
    <nav class="pages" aria-label="{{ __('pagination.label') }}">
        <ul class="pagination">
            @unless ($paginator->onFirstPage())
                <li class="page-item"><a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ __('pagination.previous') }}</a></li>
            @endunless
            @foreach ($elements as $element)
                {{-- A long row of pages is shortened, the gap arrives here as three dots. --}}
                {{-- الصف الطويل من الصفحات يُختصر، والفراغ يصل إلى هنا كثلاث نقاط --}}
                @if (is_string($element))
                    <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                @else
                    @foreach ($element as $page => $url)
                        <li @class(['page-item', 'active' => $page === $paginator->currentPage()])><a class="page-link" href="{{ $url }}" @if ($page === $paginator->currentPage()) aria-current="page" @endif>{{ $page }}</a></li>
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('pagination.next') }}</a></li>
            @endif
        </ul>
    </nav>
@endif
