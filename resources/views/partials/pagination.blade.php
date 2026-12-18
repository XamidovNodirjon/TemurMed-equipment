{{-- Shared pagination for catalog, news and projects (blue-900 brand style). --}}
@if ($paginator->hasPages())
    @php
        $focus = 'focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-900 focus-visible:ring-offset-2';
        $navBtn = 'group inline-flex h-12 items-center justify-center gap-2 rounded-2xl border px-4 sm:px-5 text-xs font-semibold uppercase tracking-[0.14em] transition-all duration-200 ' . $focus;
        $navIdle = 'border-gray-200 bg-white text-gray-700 shadow-sm hover:border-blue-900 hover:bg-blue-900 hover:text-white hover:shadow-md hover:shadow-blue-900/20 active:scale-[0.97]';
        $navDisabled = 'border-gray-100 bg-white/60 text-gray-300 cursor-not-allowed';
        $pageBtn = 'inline-flex h-10 min-w-10 items-center justify-center rounded-xl px-3 text-sm font-semibold tabular-nums transition-all duration-200 ' . $focus;
        $pageIdle = 'text-gray-600 hover:bg-blue-50 hover:text-blue-900 active:scale-95';
        $pageActive = 'bg-blue-900 text-white shadow-md shadow-blue-900/25';
        $prevIcon = '<svg class="h-4 w-4 transition-transform duration-200 group-hover:-translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>';
        $nextIcon = '<svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>';
        $num = fn ($value) => '<span class="font-semibold text-gray-900 tabular-nums">' . (int) $value . '</span>';
    @endphp

    <nav role="navigation" aria-label="{{ __('pagination.label') }}" class="flex w-full flex-col items-center gap-5">
        <div class="flex items-center gap-2 sm:gap-3">
            {{-- Previous page --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}" class="{{ $navBtn }} {{ $navDisabled }}">
                    {!! $prevIcon !!}
                    <span class="hidden sm:inline">{{ __('pagination.previous') }}</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}" class="{{ $navBtn }} {{ $navIdle }}">
                    {!! $prevIcon !!}
                    <span class="hidden sm:inline">{{ __('pagination.previous') }}</span>
                </a>
            @endif

            {{-- Mobile: compact "current / last" indicator --}}
            <span class="sm:hidden inline-flex h-12 items-center rounded-2xl bg-white px-5 text-sm font-semibold tabular-nums text-gray-400 shadow-sm ring-1 ring-gray-200">
                <span class="text-blue-900">{{ $paginator->currentPage() }}</span>
                <span class="mx-2 text-gray-300">/</span>
                <span class="text-gray-500">{{ $paginator->lastPage() }}</span>
            </span>

            {{-- Desktop: page numbers in one panel --}}
            <div class="hidden sm:flex items-center gap-1 rounded-2xl bg-white p-1 shadow-sm ring-1 ring-gray-200">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-hidden="true" class="inline-flex h-10 w-7 select-none items-center justify-center text-sm font-semibold tracking-widest text-gray-300">&hellip;</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="{{ $pageBtn }} {{ $pageActive }}">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" aria-label="{{ __('pagination.page', ['page' => $page]) }}" class="{{ $pageBtn }} {{ $pageIdle }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            {{-- Next page --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}" class="{{ $navBtn }} {{ $navIdle }}">
                    <span class="hidden sm:inline">{{ __('pagination.next') }}</span>
                    {!! $nextIcon !!}
                </a>
            @else
                <span aria-disabled="true" aria-label="{{ __('pagination.next') }}" class="{{ $navBtn }} {{ $navDisabled }}">
                    <span class="hidden sm:inline">{{ __('pagination.next') }}</span>
                    {!! $nextIcon !!}
                </span>
            @endif
        </div>

        {{-- Result summary (numbers are cast to int, so raw output is safe).
             Hidden on out-of-range pages (e.g. ?page=2 with 11 items) where firstItem() is null. --}}
        @if ($paginator->firstItem())
            <p class="text-[13px] text-gray-500">
                {!! __('pagination.showing', [
                    'from' => $num($paginator->firstItem()),
                    'to' => $num($paginator->lastItem()),
                    'total' => $num($paginator->total()),
                ]) !!}
            </p>
        @endif
    </nav>
@endif
