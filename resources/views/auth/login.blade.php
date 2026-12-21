@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="mb-6">
        <h2 class="font-serif text-[1.7rem] font-medium tracking-tight text-[#18181B]">Masuk ke RksShop</h2>
        <p class="mt-1.5 text-sm leading-relaxed text-[#5C554C]">
            Masukkan email dan kata sandi akun admin Anda untuk mengelola katalog produk.
        </p>
    </div>

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5" novalidate>
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-xs font-medium tracking-[0.02em] text-[#5C554C]">Alamat Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="email"
                autofocus
                required
                placeholder="admin@rksshop.test"
                class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#18181B] shadow-[0_1px_2px_rgba(24,24,27,0.03)] transition-[border-color,box-shadow,background-color] duration-180 placeholder:text-[#9A9082] focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border-[#D9A7A7] bg-[#FBF3F3]/60 focus:border-[#8E2B2B] focus:ring-[#8E2B2B]/15' : 'border-[#E6E0D6] bg-white focus:border-[#A88952] focus:ring-[#A88952]/20' }}"
            >
            @error('email')
                <p class="mt-1.5 text-xs font-medium text-[#8E2B2B]">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div x-data="{ showPassword: false }">
            <label for="password" class="block text-xs font-medium tracking-[0.02em] text-[#5C554C]">Kata Sandi</label>
            <div class="relative mt-1.5">
                <input
                    id="password"
                    name="password"
                    :type="showPassword ? 'text' : 'password'"
                    autocomplete="current-password"
                    required
                    placeholder="Masukkan kata sandi"
                    class="block w-full rounded-xl border px-3.5 py-2.5 pr-11 text-sm text-[#18181B] shadow-[0_1px_2px_rgba(24,24,27,0.03)] transition-[border-color,box-shadow,background-color] duration-180 placeholder:text-[#9A9082] focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-[#D9A7A7] bg-[#FBF3F3]/60 focus:border-[#8E2B2B] focus:ring-[#8E2B2B]/15' : 'border-[#E6E0D6] bg-white focus:border-[#A88952] focus:ring-[#A88952]/20' }}"
                >
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                    class="btn-apple absolute inset-y-0 right-0 flex items-center px-3 text-[#857C70] hover:text-[#18181B]"
                >
                    <svg x-show="!showPassword" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs font-medium text-[#8E2B2B]">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center justify-between">
            <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-[#5C554C]">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-[#D5C9B6] text-[#18181B] accent-[#18181B] focus:ring-[#A88952]/30"
                >
                <span>Ingat saya</span>
            </label>
        </div>

        {{-- Submit --}}
        <button
            type="submit"
            class="btn-apple inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#18181B] px-4 py-2.5 text-sm font-medium tracking-[0.01em] text-[#FAF8F5] shadow-sm shadow-[#18181B]/10 hover:bg-[#27272A] focus:outline-none focus:ring-2 focus:ring-[#A88952]/40 focus:ring-offset-2 active:scale-[0.97]"
        >
            Masuk
        </button>
    </form>

    <div class="mt-6 border-t border-[#EFEAE1] pt-5 text-center text-sm text-[#5C554C]">
        Belum punya akun?
        <a href="{{ route('register') }}" class="btn-apple font-semibold text-[#7C6032] hover:text-[#18181B]">
            Daftar sekarang
        </a>
    </div>
@endsection
