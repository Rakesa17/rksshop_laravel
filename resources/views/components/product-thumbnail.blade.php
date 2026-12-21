@props([
    'product',
    'size' => 'md',
])

@php
    $sizeClasses = match ($size) {
        'sm' => 'h-12 w-12 rounded-lg border border-slate-200/80',
        'md' => 'h-14 w-14 rounded-xl border border-slate-200/80',
        'lg' => 'h-24 w-24 rounded-2xl border border-slate-200/80',
        'card' => 'aspect-square w-full',
        'full' => 'aspect-square w-full rounded-2xl border border-slate-200/80',
        default => 'h-14 w-14 rounded-xl border border-slate-200/80',
    };

    $iconSizes = match ($size) {
        'sm' => 'h-5 w-5',
        'md' => 'h-6 w-6',
        'lg' => 'h-9 w-9',
        'card' => 'h-11 w-11',
        'full' => 'h-14 w-14',
        default => 'h-6 w-6',
    };

    $palettes = [
        'from-indigo-50/90 via-slate-50 to-sky-50/80 text-indigo-400',
        'from-sky-50/90 via-slate-50 to-blue-50/80 text-sky-400',
        'from-emerald-50/90 via-slate-50 to-teal-50/80 text-emerald-400',
        'from-amber-50/90 via-slate-50 to-orange-50/80 text-amber-400',
        'from-violet-50/90 via-slate-50 to-indigo-50/80 text-violet-400',
    ];
    $palette = $palettes[($product->id ?? 0) % count($palettes)];
    $fotoUrl = $product->foto_url;
    $isCard = $size === 'card';
@endphp

<div
    x-data="{ failed: false }"
    {{ $attributes->merge(['class' => "relative shrink-0 overflow-hidden bg-slate-100 {$sizeClasses}"]) }}
>
    @if ($fotoUrl)
        <img
            src="{{ $fotoUrl }}"
            alt="{{ $product->nama }}"
            loading="lazy"
            x-show="!failed"
            x-on:error="failed = true"
            class="h-full w-full object-cover {{ $isCard ? 'product-card-img group-hover:scale-[1.04]' : '' }}"
        >
        <div
            x-show="failed"
            x-cloak
            class="flex h-full w-full flex-col items-center justify-center gap-1.5 bg-gradient-to-br {{ $palette }}"
        >
            <svg class="{{ $iconSizes }}" fill="none" viewBox="0 0 24 24" stroke-width="1.4" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
            </svg>
            @if ($size === 'full')
                <span class="text-xs font-medium text-slate-500">Foto tidak tersedia</span>
            @endif
        </div>
    @else
        <div class="flex h-full w-full flex-col items-center justify-center gap-1.5 bg-gradient-to-br {{ $palette }} {{ $isCard ? 'product-card-img group-hover:scale-[1.04]' : '' }}">
            <svg class="{{ $iconSizes }}" fill="none" viewBox="0 0 24 24" stroke-width="1.4" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
            </svg>
            @if ($size === 'full')
                <span class="text-xs font-medium text-slate-500">Belum ada foto produk</span>
            @endif
        </div>
    @endif
</div>
