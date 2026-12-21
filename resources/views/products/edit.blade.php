@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="space-y-6">
        {{-- Breadcrumb & Header --}}
        <div>
            <nav class="mb-2 flex items-center gap-2 text-xs text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('products.index') }}" class="btn-apple hover:text-indigo-600">Daftar Produk</a>
                <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
                <span class="font-medium text-slate-700">Edit Produk</span>
            </nav>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">Edit Produk</h1>
            <p class="mt-1 text-sm text-slate-500">
                Perbarui informasi produk <span class="font-medium text-slate-700">{{ $product->nama }}</span>.
            </p>
        </div>

        {{-- Form Card --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs sm:p-8">
            <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
                @include('products._form', ['product' => $product, 'submitLabel' => 'Simpan Perubahan'])
            </form>
        </div>
    </div>
@endsection
