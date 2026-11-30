@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Navigasi halaman">
        {{-- Tombol Sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span class="pg-item disabled" aria-disabled="true" aria-label="Sebelumnya">&lsaquo;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pg-item" rel="prev" aria-label="Sebelumnya">&lsaquo;</a>
        @endif

        {{-- Deretan Nomor Halaman --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pg-dots">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pg-item active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="pg-item">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Tombol Berikutnya --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pg-item" rel="next" aria-label="Berikutnya">&rsaquo;</a>
        @else
            <span class="pg-item disabled" aria-disabled="true" aria-label="Berikutnya">&rsaquo;</span>
        @endif
    </nav>
@endif