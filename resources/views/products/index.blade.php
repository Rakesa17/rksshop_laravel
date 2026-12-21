@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
    <div
        x-data="{
            deleteModal: { open: false, name: '', url: '' },
            openDelete(name, url) {
                this.deleteModal = { open: true, name, url };
            },
            closeDelete() {
                this.deleteModal.open = false;
            }
        }"
        class="space-y-6"
    >
        {{-- Clean Page Header with Single Primary CTA --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="font-serif text-3xl font-medium tracking-tight text-[#18181B] sm:text-[2.1rem]">Daftar Produk</h1>
                <p class="mt-1 text-sm text-[#5C554C]">
                    @if ($search !== '')
                        Menampilkan <span class="font-semibold text-[#18181B]">{{ $products->total() }}</span> hasil untuk
                        &ldquo;<span class="font-medium text-[#18181B]">{{ $search }}</span>&rdquo;
                    @else
                        Kelola katalog produk RksShop dengan tampilan bersih dan elegan.
                    @endif
                </p>
            </div>

            <a
                href="{{ route('products.create') }}"
                class="btn-apple inline-flex items-center justify-center gap-2 rounded-xl bg-[#18181B] px-4 py-2.5 text-sm font-medium tracking-[0.01em] text-[#FAF8F5] shadow-sm shadow-[#18181B]/10 hover:bg-[#27272A] focus:outline-none focus:ring-2 focus:ring-[#A88952]/40 focus:ring-offset-2 active:scale-[0.97]"
            >
                <svg class="h-4 w-4 text-[#D4B886]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Produk
            </a>
        </div>

        {{-- Compact Unified Search Bar --}}
        <form
            method="GET"
            action="{{ route('products.index') }}"
            class="flex w-full max-w-md items-center gap-1 rounded-2xl border border-[#E6E0D6] bg-white p-1.5 shadow-[0_2px_10px_rgba(24,24,27,0.04)] transition-[border-color,box-shadow] duration-200 focus-within:border-[#A88952] focus-within:ring-2 focus-within:ring-[#A88952]/20"
        >
            <div class="relative flex min-w-0 flex-1 items-center">
                <svg class="pointer-events-none ml-2.5 h-4 w-4 shrink-0 text-[#857C70]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama produk..."
                    aria-label="Cari nama produk"
                    class="w-full min-w-0 border-0 bg-transparent px-2.5 py-1.5 text-sm text-[#18181B] placeholder:text-[#9A9082] focus:outline-none focus:ring-0"
                >
                @if ($search !== '')
                    <a
                        href="{{ route('products.index') }}"
                        title="Reset pencarian"
                        aria-label="Reset pencarian"
                        class="btn-apple mr-1 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-[#857C70] hover:bg-[#F3EFE8] hover:text-[#18181B] active:scale-[0.94]"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </a>
                @endif
            </div>

            <button
                type="submit"
                class="btn-apple shrink-0 rounded-xl bg-[#18181B] px-4 py-2 text-sm font-medium text-[#FAF8F5] hover:bg-[#27272A] focus:outline-none focus:ring-2 focus:ring-[#A88952]/40 active:scale-[0.97]"
            >
                Cari
            </button>
        </form>

        @if ($products->count() > 0)
            {{-- Shopee-style Responsive Product Grid --}}
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4 lg:gap-5">
                @foreach ($products as $product)
                    <article
                        style="--enter-delay: {{ min($loop->index, 7) * 35 }}ms"
                        class="product-card group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E6E0D6] bg-white shadow-[0_2px_10px_rgba(24,24,27,0.04)] hover:-translate-y-1 hover:border-[#D7CBB8] hover:shadow-[0_14px_28px_rgba(24,24,27,0.07)]"
                    >
                        {{-- Product Square Photo --}}
                        <a href="{{ route('products.show', $product) }}" class="block overflow-hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-[#A88952]">
                            <x-product-thumbnail :product="$product" size="card" />
                        </a>

                        {{-- Product Info & Bottom-Aligned Action Bar --}}
                        <div class="flex flex-1 flex-col p-3.5 sm:p-4">
                            <a
                                href="{{ route('products.show', $product) }}"
                                class="line-clamp-2 min-h-[2.6rem] font-sans text-sm font-medium leading-snug text-[#18181B] transition-colors duration-150 hover:text-[#7C6032]"
                            >
                                {{ $product->nama }}
                            </a>

                            <p class="mt-1.5 tabular-nums tracking-tight text-[#18181B]">
                                <span class="text-xs font-normal text-[#6E665C]">Rp</span>
                                <span class="text-[15px] font-semibold sm:text-base">{{ number_format((int) $product->harga, 0, ',', '.') }}</span>
                            </p>

                            <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-[#5C554C]">
                                {{ filled($product->deskripsi) ? $product->deskripsi : 'Belum ada deskripsi produk.' }}
                            </p>

                            {{-- Action Bar --}}
                            <div class="mt-auto flex items-center gap-1.5 border-t border-[#EFEAE1] pt-3">
                                <a
                                    href="{{ route('products.show', $product) }}"
                                    title="Detail produk"
                                    aria-label="Detail {{ $product->nama }}"
                                    class="btn-apple inline-flex flex-1 items-center justify-center gap-1 rounded-xl border border-[#E2DBD0] bg-white px-2 py-2 text-xs font-medium text-[#3F3A34] hover:bg-[#F5F1EB] active:scale-[0.97]"
                                >
                                    <svg class="h-3.5 w-3.5 shrink-0 sm:hidden xl:block" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <span class="hidden sm:inline">Detail</span>
                                </a>

                                <a
                                    href="{{ route('products.edit', $product) }}"
                                    title="Edit produk"
                                    aria-label="Edit {{ $product->nama }}"
                                    class="btn-apple inline-flex flex-1 items-center justify-center gap-1 rounded-xl border border-[#E7DAC2] bg-[#F6F0E6] px-2 py-2 text-xs font-medium text-[#7C6032] hover:bg-[#EDE3D2] active:scale-[0.97]"
                                >
                                    <svg class="h-3.5 w-3.5 shrink-0 sm:hidden xl:block" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                                    </svg>
                                    <span class="hidden sm:inline">Edit</span>
                                </a>

                                <button
                                    type="button"
                                    title="Hapus produk"
                                    aria-label="Hapus {{ $product->nama }}"
                                    @click="openDelete({{ Js::from($product->nama) }}, {{ Js::from(route('products.destroy', $product)) }})"
                                    class="btn-apple inline-flex flex-1 items-center justify-center gap-1 rounded-xl border border-[#EED8D8] bg-[#FBF3F3] px-2 py-2 text-xs font-medium text-[#8E2B2B] hover:bg-[#F5E5E5] active:scale-[0.97]"
                                >
                                    <svg class="h-3.5 w-3.5 shrink-0 sm:hidden xl:block" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                    <span class="hidden sm:inline">Hapus</span>
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if ($products->hasPages())
                <div class="rounded-2xl border border-[#E6E0D6] bg-white px-4 py-3.5 shadow-[0_2px_10px_rgba(24,24,27,0.04)] sm:px-6">
                    {{ $products->links('components.pagination') }}
                </div>
            @endif
        @else
            {{-- Clean Empty State --}}
            <div class="rounded-2xl border border-[#E6E0D6] bg-white px-6 py-16 text-center shadow-[0_2px_10px_rgba(24,24,27,0.04)]">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-[#F3EFE8] to-[#E9E2D7] text-[#9A9082]">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.4" stroke="currentColor">
                        @if ($search !== '')
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        @endif
                    </svg>
                </div>
                <h2 class="mt-4 font-serif text-xl font-medium text-[#18181B]">
                    {{ $search !== '' ? 'Produk tidak ditemukan' : 'Belum ada produk' }}
                </h2>
                <p class="mx-auto mt-1.5 max-w-sm text-sm text-[#5C554C]">
                    @if ($search !== '')
                        Tidak ada produk dengan kata kunci &ldquo;{{ $search }}&rdquo;. Coba gunakan kata kunci lain atau reset pencarian.
                    @else
                        Katalog RksShop masih kosong. Mulai tambahkan produk pertama Anda sekarang.
                    @endif
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    @if ($search !== '')
                        <a
                            href="{{ route('products.index') }}"
                            class="btn-apple inline-flex items-center rounded-xl border border-[#E2DBD0] bg-white px-4 py-2 text-sm font-medium text-[#3F3A34] hover:bg-[#F5F1EB] active:scale-[0.97]"
                        >
                            Reset Pencarian
                        </a>
                    @endif
                    <a
                        href="{{ route('products.create') }}"
                        class="btn-apple inline-flex items-center gap-2 rounded-xl bg-[#18181B] px-4 py-2 text-sm font-medium text-[#FAF8F5] shadow-sm shadow-[#18181B]/10 hover:bg-[#27272A] active:scale-[0.97]"
                    >
                        <svg class="h-4 w-4 text-[#D4B886]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah Produk
                    </a>
                </div>
            </div>
        @endif

        {{-- Alpine.js Delete Confirmation Modal --}}
        <x-delete-modal />
    </div>
@endsection
