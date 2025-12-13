@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-center my-4">
        <ul class="inline-flex items-center space-x-2 bg-white border border-[#e9e2d3] rounded-lg px-3 py-2">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li aria-disabled="true" aria-label="&laquo; Previous">
                    <span class="px-3 py-1 text-gray-400 rounded">&laquo;</span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-1 rounded border border-transparent hover:bg-amber-50">&laquo;</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="px-3 py-1 text-gray-500">{{ $element }}</li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span aria-current="page" class="px-3 py-1 rounded bg-amber-500 text-white font-medium">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}" class="px-3 py-1 rounded border border-transparent hover:bg-amber-50">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-1 rounded border border-transparent hover:bg-amber-50">&raquo;</a>
                </li>
            @else
                <li aria-disabled="true" aria-label="Next &raquo;">
                    <span class="px-3 py-1 text-gray-400 rounded">&raquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
