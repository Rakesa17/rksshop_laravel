<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masuk') — RksShop</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans text-[#18181B]">
    <div class="grid min-h-screen lg:grid-cols-12">
        {{-- Luxury Boutique Brand Highlight Panel (Desktop) --}}
        <aside class="guest-aside-surface relative hidden flex-col justify-between overflow-hidden p-10 text-[#FAF8F5] lg:col-span-5 lg:flex xl:p-14">
            <div class="relative z-10 flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#D4B886]/35 bg-[#27272A] text-[#D4B886] shadow-sm">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                </div>
                <div class="leading-tight">
                    <span class="block font-serif text-xl font-semibold tracking-tight text-[#FAF8F5]">RksShop</span>
                    <span class="block text-[10px] font-medium uppercase tracking-[0.14em] text-[#D4B886]/80">Admin E-Commerce</span>
                </div>
            </div>

            <div class="relative z-10 space-y-6">
                <div class="h-px w-12 bg-[#D4B886]/70"></div>
                <h1 class="font-serif text-3xl font-medium leading-[1.2] tracking-tight text-[#FAF8F5] xl:text-[2.45rem]">
                    Kelola katalog produk dengan tenang, rapi, dan berkelas.
                </h1>
                <p class="max-w-md text-sm leading-relaxed text-[#CFC8BC]">
                    Tambah, perbarui, cari, dan atur foto produk RksShop dalam satu dashboard admin yang responsif dan nyaman digunakan di desktop maupun perangkat mobile.
                </p>

                <ul class="space-y-3 pt-2 text-sm text-[#EDE7DD]">
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full border border-[#D4B886]/30 bg-[#D4B886]/15 text-[#D4B886]">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        CRUD produk lengkap dengan format harga Rupiah
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full border border-[#D4B886]/30 bg-[#D4B886]/15 text-[#D4B886]">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        Unggah & pratinjau foto produk secara instan
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full border border-[#D4B886]/30 bg-[#D4B886]/15 text-[#D4B886]">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        Pencarian cepat, pagination, dan autentikasi aman
                    </li>
                </ul>
            </div>

            <p class="relative z-10 text-xs tracking-[0.02em] text-[#9A9082]">
                &copy; {{ date('Y') }} RksShop. Seluruh hak cipta dilindungi.
            </p>
        </aside>

        {{-- Auth Form Panel --}}
        <main class="flex items-center justify-center px-4 py-10 sm:px-6 lg:col-span-7 lg:px-12">
            <div class="w-full max-w-md">
                {{-- Mobile Brand Header --}}
                <div class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#18181B] text-[#D4B886] shadow-sm shadow-[#18181B]/15">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <span class="block font-serif text-xl font-semibold tracking-tight text-[#18181B]">RksShop</span>
                        <span class="block text-[10px] font-medium uppercase tracking-[0.12em] text-[#857C70]">Admin E-Commerce</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#E6E0D6] bg-white p-6 shadow-[0_10px_30px_rgba(24,24,27,0.05)] sm:p-8">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <x-toast />
</body>
</html>
