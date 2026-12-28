@props(['paginator', 'elements' => null])

@php
    if ($elements === null && $paginator->hasPages()) {
        $window = \Illuminate\Pagination\UrlWindow::make($paginator);
        $elements = array_filter([
            $window['first'],
            is_array($window['slider']) ? '...' : null,
            $window['slider'],
            is_array($window['last']) ? '...' : null,
            $window['last'],
        ]);
    }
@endphp

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col gap-3 border-t border-[#EAECF0] px-3 py-3 text-xs sm:flex-row sm:items-center sm:justify-between">
        <p class="text-[11px] text-[#667085]">Menampilkan <span class="font-semibold text-[#344054]">{{ $paginator->firstItem() ?? 0 }}-{{ $paginator->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-[#344054]">{{ number_format($paginator->total(), 0, ',', '.') }}</span> data</p>
        <div class="flex items-center justify-between gap-1 sm:justify-end">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="rounded-lg border border-[#EAECF0] px-2.5 py-2 text-[#98A2B3]">Prev</span>
            @else
                <a rel="prev" href="{{ $paginator->previousPageUrl() }}" class="rounded-lg border border-[#D0D5DD] px-2.5 py-2 text-[#344054] hover:border-[#BAE3F5] hover:bg-[#EBF5FB] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#00629B]">Prev</a>
            @endif
            <div class="flex items-center gap-1">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-hidden="true" class="px-1 text-[#667085]">...</span>
                    @endif
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="min-w-8 rounded-lg border border-[#00629B] bg-[#EBF5FB] px-2 py-2 text-center font-semibold text-[#00629B]">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="min-w-8 rounded-lg border border-transparent px-2 py-2 text-center text-[#475467] hover:border-[#EAECF0] hover:bg-[#F8FAFC] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#00629B]">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>
            @if ($paginator->hasMorePages())
                <a rel="next" href="{{ $paginator->nextPageUrl() }}" class="rounded-lg border border-[#D0D5DD] px-2.5 py-2 text-[#344054] hover:border-[#BAE3F5] hover:bg-[#EBF5FB] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#00629B]">Next</a>
            @else
                <span aria-disabled="true" class="rounded-lg border border-[#EAECF0] px-2.5 py-2 text-[#98A2B3]">Next</span>
            @endif
        </div>
    </nav>
@endif
