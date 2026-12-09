@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-between">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="relative inline-flex items-center px-4 py-2 text-sm text-slate-500 bg-white border border-slate-300 cursor-default leading-5 rounded-2xl">
                {!! __('pagination.previous') !!}
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-4 py-2 text-sm text-slate-600 bg-white border border-slate-300 leading-5 rounded-2xl hover:text-slate-500 focus:outline-none focus:ring-2 ring-slate-300 focus:border-indigo-300 active:bg-slate-100 active:text-slate-800 transition ease-in-out duration-100">
                {!! __('pagination.previous') !!}
            </a>
        @endif

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-4 py-2 text-sm text-slate-600 bg-white border border-slate-300 leading-5 rounded-2xl hover:text-slate-500 focus:outline-none focus:ring-2 ring-slate-300 focus:border-indigo-300 active:bg-slate-100 active:text-slate-800 transition ease-in-out duration-100">
                {!! __('pagination.next') !!}
            </a>
        @else
            <span class="relative inline-flex items-center px-4 py-2 text-sm text-slate-500 bg-white border border-slate-300 cursor-default leading-5 rounded-2xl">
                {!! __('pagination.next') !!}
            </span>
        @endif
    </nav>
@endif
