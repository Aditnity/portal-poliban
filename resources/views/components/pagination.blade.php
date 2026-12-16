@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman berita" class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-sm text-slate-500">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-200 bg-slate-100 text-sm font-medium text-slate-400 cursor-not-allowed">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm font-medium text-navy hover:border-gold hover:text-gold">
                    Sebelumnya
                </a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 1), min($paginator->lastPage(), $paginator->currentPage() + 1)) as $page => $url)
                @if ($page === $paginator->currentPage())
                    <span aria-current="page" class="inline-flex items-center justify-center min-w-10 px-3 py-2 rounded-lg bg-navy text-sm font-semibold text-white">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="inline-flex items-center justify-center min-w-10 px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm font-medium text-navy hover:border-gold hover:text-gold" aria-label="Halaman {{ $page }}">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm font-medium text-navy hover:border-gold hover:text-gold">
                    Berikutnya
                </a>
            @else
                <span aria-disabled="true" class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-200 bg-slate-100 text-sm font-medium text-slate-400 cursor-not-allowed">
                    Berikutnya
                </span>
            @endif
        </div>
    </nav>
@endif
