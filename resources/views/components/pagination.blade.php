@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-[#5C554C]">
            Menampilkan
            <span class="font-semibold text-[#18181B]">{{ $paginator->firstItem() }}</span>
            sampai
            <span class="font-semibold text-[#18181B]">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-[#18181B]">{{ $paginator->total() }}</span>
            produk
        </p>

        <div class="inline-flex items-center gap-1.5">
            {{-- Tombol Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-1 rounded-xl border border-[#E6E0D6]/80 bg-[#F3EFE8]/70 px-3 py-1.5 text-sm font-medium text-[#A89F92]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                    <span class="hidden sm:inline">Sebelumnya</span>
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    class="btn-apple inline-flex items-center gap-1 rounded-xl border border-[#E2DBD0] bg-white px-3 py-1.5 text-sm font-medium text-[#3F3A34] hover:border-[#D5C9B6] hover:bg-[#F5F1EB] hover:text-[#18181B] active:scale-[0.97]"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                    <span class="hidden sm:inline">Sebelumnya</span>
                </a>
            @endif

            {{-- Nomor Halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-1.5 text-sm text-[#857C70]">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex h-8 min-w-8 items-center justify-center rounded-xl bg-[#18181B] px-2.5 text-sm font-semibold text-[#FAF8F5] shadow-sm shadow-[#18181B]/10">
                                {{ $page }}
                            </span>
                        @else
                            <a
                                href="{{ $url }}"
                                class="btn-apple inline-flex h-8 min-w-8 items-center justify-center rounded-xl border border-[#E2DBD0] bg-white px-2.5 text-sm font-medium text-[#3F3A34] hover:border-[#D5C9B6] hover:bg-[#F5F1EB] hover:text-[#18181B] active:scale-[0.97]"
                            >
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol Berikutnya --}}
            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    class="btn-apple inline-flex items-center gap-1 rounded-xl border border-[#E2DBD0] bg-white px-3 py-1.5 text-sm font-medium text-[#3F3A34] hover:border-[#D5C9B6] hover:bg-[#F5F1EB] hover:text-[#18181B] active:scale-[0.97]"
                >
                    <span class="hidden sm:inline">Berikutnya</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            @else
                <span class="inline-flex items-center gap-1 rounded-xl border border-[#E6E0D6]/80 bg-[#F3EFE8]/70 px-3 py-1.5 text-sm font-medium text-[#A89F92]">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
