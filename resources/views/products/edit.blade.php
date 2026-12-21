@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="space-y-6">
        {{-- Breadcrumb & Header --}}
        <div>
            <nav class="mb-2 flex items-center gap-2 text-xs tracking-[0.02em] text-[#857C70]" aria-label="Breadcrumb">
                <a href="{{ route('products.index') }}" class="btn-apple hover:text-[#7C6032]">Daftar Produk</a>
                <svg class="h-3.5 w-3.5 text-[#A89F92]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
                <span class="font-medium text-[#3F3A34]">Edit Produk</span>
            </nav>
            <h1 class="font-serif text-3xl font-medium tracking-tight text-[#18181B] sm:text-[2.1rem]">Edit Produk</h1>
            <p class="mt-1 text-sm text-[#5C554C]">
                Perbarui informasi produk <span class="font-medium text-[#18181B]">{{ $product->nama }}</span>.
            </p>
        </div>

        {{-- Form Card --}}
        <div class="rounded-2xl border border-[#E6E0D6] bg-white p-5 shadow-[0_4px_20px_rgba(24,24,27,0.04)] sm:p-8">
            <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
                @include('products._form', ['product' => $product, 'submitLabel' => 'Simpan Perubahan'])
            </form>
        </div>
    </div>
@endsection
