@extends('layouts.app')

@section('title', $product->nama)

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
        {{-- Breadcrumb & Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <nav class="mb-2 flex items-center gap-2 text-xs tracking-[0.02em] text-[#857C70]" aria-label="Breadcrumb">
                    <a href="{{ route('products.index') }}" class="btn-apple hover:text-[#7C6032]">Daftar Produk</a>
                    <svg class="h-3.5 w-3.5 text-[#A89F92]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                    <span class="font-medium text-[#3F3A34]">Detail Produk</span>
                </nav>
                <h1 class="font-serif text-3xl font-medium tracking-tight text-[#18181B] sm:text-[2.1rem]">Detail Produk</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('products.index') }}"
                    class="btn-apple inline-flex items-center rounded-xl border border-[#E2DBD0] bg-white px-4 py-2 text-sm font-medium text-[#3F3A34] shadow-[0_1px_4px_rgba(24,24,27,0.03)] hover:bg-[#F5F1EB] active:scale-[0.97]"
                >
                    Kembali
                </a>
                <a
                    href="{{ route('products.edit', $product) }}"
                    class="btn-apple inline-flex items-center gap-1.5 rounded-xl bg-[#18181B] px-4 py-2 text-sm font-medium text-[#FAF8F5] shadow-sm shadow-[#18181B]/10 hover:bg-[#27272A] active:scale-[0.97]"
                >
                    <svg class="h-4 w-4 text-[#D4B886]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                    </svg>
                    Edit Produk
                </a>
                <button
                    type="button"
                    @click="openDelete({{ Js::from($product->nama) }}, {{ Js::from(route('products.destroy', $product)) }})"
                    class="btn-apple inline-flex items-center gap-1.5 rounded-xl border border-[#EED8D8] bg-[#FBF3F3] px-4 py-2 text-sm font-medium text-[#8E2B2B] hover:bg-[#F5E5E5] active:scale-[0.97]"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    Hapus
                </button>
            </div>
        </div>

        {{-- Detail Card --}}
        <div class="overflow-hidden rounded-2xl border border-[#E6E0D6] bg-white p-5 shadow-[0_4px_20px_rgba(24,24,27,0.04)] sm:p-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <x-product-thumbnail :product="$product" size="full" />
                </div>

                <div class="flex flex-col justify-between lg:col-span-7">
                    <div class="space-y-5">
                        <div>
                            <span class="inline-flex items-center rounded-lg border border-[#E7DAC2] bg-[#F6F0E6] px-2.5 py-1 text-xs font-medium tracking-[0.02em] text-[#7C6032]">
                                ID Produk #{{ $product->id }}
                            </span>
                            <h2 class="mt-3 font-sans text-xl font-semibold tracking-tight text-[#18181B] sm:text-2xl">{{ $product->nama }}</h2>
                            <p class="mt-2.5 tabular-nums tracking-tight text-[#18181B]">
                                <span class="text-sm font-normal text-[#6E665C]">Rp</span>
                                <span class="text-2xl font-semibold sm:text-[1.75rem]">{{ number_format((int) $product->harga, 0, ',', '.') }}</span>
                            </p>
                        </div>

                        <div class="border-t border-[#EFEAE1] pt-5">
                            <h3 class="text-xs font-semibold uppercase tracking-[0.08em] text-[#857C70]">Deskripsi Produk</h3>
                            <p class="mt-2.5 whitespace-pre-line text-sm leading-relaxed text-[#5C554C]">
                                {{ filled($product->deskripsi) ? $product->deskripsi : 'Belum ada deskripsi yang ditambahkan untuk produk ini.' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 grid grid-cols-1 gap-4 border-t border-[#EFEAE1] pt-5 text-xs text-[#857C70] sm:grid-cols-2">
                        <div>
                            <span class="block font-medium tracking-[0.02em] text-[#9A9082]">Dibuat pada</span>
                            <span class="mt-0.5 block font-medium text-[#3F3A34]">{{ $product->created_at?->format('d M Y, H:i') }}</span>
                        </div>
                        <div>
                            <span class="block font-medium tracking-[0.02em] text-[#9A9082]">Terakhir diperbarui</span>
                            <span class="mt-0.5 block font-medium text-[#3F3A34]">{{ $product->updated_at?->format('d M Y, H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <x-delete-modal />
    </div>
@endsection
