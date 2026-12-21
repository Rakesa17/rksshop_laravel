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
                <nav class="mb-2 flex items-center gap-2 text-xs text-slate-500" aria-label="Breadcrumb">
                    <a href="{{ route('products.index') }}" class="btn-apple hover:text-indigo-600">Daftar Produk</a>
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                    <span class="font-medium text-slate-700">Detail Produk</span>
                </nav>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">{{ $product->nama }}</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('products.index') }}"
                    class="btn-apple inline-flex items-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-2xs hover:border-slate-300 hover:bg-slate-50 active:scale-[0.97]"
                >
                    Kembali
                </a>
                <a
                    href="{{ route('products.edit', $product) }}"
                    class="btn-apple inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 hover:bg-indigo-700 active:scale-[0.97]"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                    </svg>
                    Edit Produk
                </a>
                <button
                    type="button"
                    @click="openDelete({{ Js::from($product->nama) }}, {{ Js::from(route('products.destroy', $product)) }})"
                    class="btn-apple inline-flex items-center gap-1.5 rounded-xl border border-rose-200/80 bg-rose-50/90 px-4 py-2 text-sm font-semibold text-rose-700 hover:border-rose-300 hover:bg-rose-100 active:scale-[0.97]"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    Hapus
                </button>
            </div>
        </div>

        {{-- Detail Card --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs sm:p-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <x-product-thumbnail :product="$product" size="full" />
                </div>

                <div class="flex flex-col justify-between lg:col-span-7">
                    <div class="space-y-5">
                        <div>
                            <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                                ID Produk #{{ $product->id }}
                            </span>
                            <h2 class="mt-3 text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">{{ $product->nama }}</h2>
                            <p class="mt-2.5 text-2xl font-bold tabular-nums tracking-tight text-indigo-600">
                                {{ $product->formatted_harga }}
                            </p>
                        </div>

                        <div class="border-t border-slate-100 pt-5">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Deskripsi Produk</h3>
                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-700">
                                {{ filled($product->deskripsi) ? $product->deskripsi : 'Belum ada deskripsi yang ditambahkan untuk produk ini.' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 grid grid-cols-1 gap-4 border-t border-slate-100 pt-5 text-xs text-slate-500 sm:grid-cols-2">
                        <div>
                            <span class="block font-medium text-slate-400">Dibuat pada</span>
                            <span class="mt-0.5 block font-medium text-slate-700">{{ $product->created_at?->format('d M Y, H:i') }}</span>
                        </div>
                        <div>
                            <span class="block font-medium text-slate-400">Terakhir diperbarui</span>
                            <span class="mt-0.5 block font-medium text-slate-700">{{ $product->updated_at?->format('d M Y, H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <x-delete-modal />
    </div>
@endsection
