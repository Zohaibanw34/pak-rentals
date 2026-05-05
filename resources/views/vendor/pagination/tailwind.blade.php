@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between py-4">
        <div class="flex justify-between flex-1 sm:hidden gap-3">
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium pr-glass border border-[var(--color-border-glass)] text-[var(--color-text-muted)] cursor-default rounded-xl transition-all duration-300 opacity-50">
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium pr-glass border border-[var(--color-border-glass)] text-[var(--color-text-primary)] hover:text-[var(--color-accent-cyan)] rounded-xl transition-all duration-300 hover:shadow-[0_0_15px_rgba(0,242,254,0.3)]">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium pr-glass border border-[var(--color-border-glass)] text-[var(--color-text-primary)] hover:text-[var(--color-accent-cyan)] rounded-xl transition-all duration-300 hover:shadow-[0_0_15px_rgba(0,242,254,0.3)]">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium pr-glass border border-[var(--color-border-glass)] text-[var(--color-text-muted)] cursor-default rounded-xl transition-all duration-300 opacity-50">
                    {!! __('pagination.next') !!}
                </span>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-[var(--color-text-muted)] font-medium">
                    {!! __('Showing') !!}
                    @if ($paginator->firstItem())
                        <span class="text-[var(--color-text-primary)]">{{ $paginator->firstItem() }}</span>
                        {!! __('to') !!}
                        <span class="text-[var(--color-text-primary)]">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    {!! __('of') !!}
                    <span class="text-[var(--color-text-primary)]">{{ $paginator->total() }}</span>
                    {!! __('results') !!}
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex items-center gap-1">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                            <span class="relative inline-flex items-center p-2 pr-glass border border-[var(--color-border-glass)] text-[var(--color-text-muted)] cursor-default rounded-xl opacity-50" aria-hidden="true">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center p-2 pr-glass border border-[var(--color-border-glass)] text-[var(--color-text-primary)] hover:text-[var(--color-accent-cyan)] rounded-xl transition-all duration-300 hover:shadow-[0_0_15px_rgba(0,242,254,0.3)]" aria-label="{{ __('pagination.previous') }}">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span aria-disabled="true">
                                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium pr-glass border border-[var(--color-border-glass)] text-[var(--color-text-muted)] cursor-default rounded-xl">{{ $element }}</span>
                            </span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page">
                                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-bold bg-[var(--color-accent-cyan)]/20 text-[var(--color-accent-cyan)] border border-[var(--color-accent-cyan)]/50 rounded-xl shadow-[0_0_15px_rgba(0,242,254,0.2)]">{{ $page }}</span>
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium pr-glass border border-[var(--color-border-glass)] text-[var(--color-text-primary)] hover:text-[var(--color-accent-cyan)] hover:border-[var(--color-accent-cyan)]/50 rounded-xl transition-all duration-300 hover:bg-[var(--color-accent-cyan)]/5" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="relative inline-flex items-center p-2 pr-glass border border-[var(--color-border-glass)] text-[var(--color-text-primary)] hover:text-[var(--color-accent-cyan)] rounded-xl transition-all duration-300 hover:shadow-[0_0_15px_rgba(0,242,254,0.3)]" aria-label="{{ __('pagination.next') }}">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                            <span class="relative inline-flex items-center p-2 pr-glass border border-[var(--color-border-glass)] text-[var(--color-text-muted)] cursor-default rounded-xl opacity-50" aria-hidden="true">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
