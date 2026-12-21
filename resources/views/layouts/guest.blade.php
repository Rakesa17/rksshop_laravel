<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masuk') — RksShop</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="grid min-h-screen lg:grid-cols-12">
        {{-- Brand Highlight Panel (Desktop) --}}
        <aside class="relative hidden flex-col justify-between overflow-hidden bg-slate-900 p-10 text-white lg:col-span-5 lg:flex xl:p-14">
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-sky-500/15 blur-3xl"></div>

            <div class="relative z-10 flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/30">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                </div>
                <div>
                    <span class="block text-lg font-semibold tracking-tight">RksShop</span>
                    <span class="block text-xs text-slate-400">Admin E-Commerce</span>
                </div>
            </div>

            <div class="relative z-10 space-y-6">
                <h1 class="text-3xl font-semibold leading-tight tracking-tight xl:text-4xl">
                    Kelola katalog produk lebih cepat, rapi, dan terukur.
                </h1>
                <p class="max-w-md text-sm leading-relaxed text-slate-300">
                    Tambah, perbarui, cari, dan atur foto produk RksShop dalam satu dashboard admin yang responsif dan nyaman digunakan di desktop maupun perangkat mobile.
                </p>

                <ul class="space-y-3 pt-2 text-sm text-slate-200">
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-indigo-500/20 text-indigo-300">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        CRUD produk lengkap dengan format harga Rupiah
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-indigo-500/20 text-indigo-300">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        Unggah & pratinjau foto produk secara instan
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-indigo-500/20 text-indigo-300">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        Pencarian cepat, pagination, dan autentikasi aman
                    </li>
                </ul>
            </div>

            <p class="relative z-10 text-xs text-slate-400">
                &copy; {{ date('Y') }} RksShop. Seluruh hak cipta dilindungi.
            </p>
        </aside>

        {{-- Auth Form Panel --}}
        <main class="flex items-center justify-center px-4 py-10 sm:px-6 lg:col-span-7 lg:px-12">
            <div class="w-full max-w-md">
                {{-- Mobile Brand Header --}}
                <div class="mb-8 flex items-center justify-center gap-2.5 lg:hidden">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                    </div>
                    <div>
                        <span class="block text-lg font-semibold tracking-tight text-slate-900">RksShop</span>
                        <span class="block text-xs text-slate-500">Admin E-Commerce</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <x-toast />
</body>
</html>
