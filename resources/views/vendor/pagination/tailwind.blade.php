@if ($paginator->hasPages())
    <nav class="flex justify-center">
        <ul class="inline-flex items-center -space-x-px text-sm">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li class="px-3 py-2 text-slate-400 bg-white border border-slate-200 rounded-l-lg">
                    ‹
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}"
                       class="px-3 py-2 text-slate-600 bg-white border border-slate-200 rounded-l-lg hover:bg-emerald-50 hover:text-emerald-600">
                        ‹
                    </a>
                </li>
            @endif

            {{-- Pages --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="px-3 py-2 text-slate-400 bg-white border border-slate-200">
                        {{ $element }}
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span class="px-3 py-2 text-white bg-emerald-600 border border-emerald-600">
                                    {{ $page }}
                                </span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}"
                                   class="px-3 py-2 text-slate-600 bg-white border border-slate-200 hover:bg-emerald-50 hover:text-emerald-600">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}"
                       class="px-3 py-2 text-slate-600 bg-white border border-slate-200 rounded-r-lg hover:bg-emerald-50 hover:text-emerald-600">
                        ›
                    </a>
                </li>
            @else
                <li class="px-3 py-2 text-slate-400 bg-white border border-slate-200 rounded-r-lg">
                    ›
                </li>
            @endif

        </ul>
    </nav>
@endif