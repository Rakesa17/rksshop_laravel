<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Panel Admin') — RksShop</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen text-slate-900">
    <div x-data="{ mobileMenuOpen: false }" class="flex min-h-screen flex-col">
        {{-- Sticky Frosted Glass Navbar --}}
        <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/75 backdrop-blur-md">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                {{-- Brand & Single Primary Nav Link --}}
                <div class="flex items-center gap-7">
                    <a href="{{ route('products.index') }}" class="group flex items-center gap-2.5">
                        <div class="btn-apple flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-indigo-500 text-white shadow-sm shadow-indigo-600/25 group-hover:shadow-md group-hover:shadow-indigo-600/30 group-active:scale-[0.96]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block text-base font-semibold tracking-tight text-slate-900">RksShop</span>
                            <span class="block text-[11px] font-medium text-slate-500">Admin Katalog</span>
                        </div>
                    </a>

                    <nav class="hidden items-center gap-1 md:flex" aria-label="Menu Utama">
                        <a
                            href="{{ route('products.index') }}"
                            class="btn-apple inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-medium active:scale-[0.97] {{ request()->routeIs('products.*') ? 'bg-indigo-600/10 text-indigo-700' : 'text-slate-600 hover:bg-slate-900/5 hover:text-slate-900' }}"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                            </svg>
                            Produk
                        </a>
                    </nav>
                </div>

                {{-- Desktop User Dropdown (Frosted Glass) --}}
                <div class="hidden items-center md:flex" x-data="{ userOpen: false }">
                    <div class="relative">
                        <button
                            type="button"
                            @click="userOpen = !userOpen"
                            @click.outside="userOpen = false"
                            @keydown.escape.window="userOpen = false"
                            class="btn-apple flex items-center gap-2.5 rounded-xl border border-slate-200/80 bg-white/80 px-2.5 py-1.5 text-left shadow-2xs hover:border-slate-300/80 hover:bg-white active:scale-[0.97]"
                        >
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-900 text-xs font-semibold text-white">
                                {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden max-w-[140px] truncate text-sm font-medium text-slate-700 lg:block">
                                {{ Auth::user()->name }}
                            </span>
                            <svg class="h-4 w-4 text-slate-400 transition-transform duration-200" :class="userOpen && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div
                            x-show="userOpen"
                            x-cloak
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95 -translate-y-1.5"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-120"
                            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                            x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                            class="absolute right-0 mt-2 w-60 origin-top-right rounded-2xl border border-slate-200/70 bg-white/85 p-1.5 shadow-xl shadow-slate-900/10 backdrop-blur-md"
                        >
                            <div class="border-b border-slate-200/60 px-3 py-2.5">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                                <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                                @csrf
                                <button
                                    type="submit"
                                    class="btn-apple flex w-full items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-rose-600 hover:bg-rose-500/10 active:scale-[0.98]"
                                >
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                    </svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Mobile Menu Toggle --}}
                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    aria-label="Buka menu navigasi"
                    class="btn-apple inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200/80 bg-white/80 text-slate-600 hover:bg-white active:scale-[0.96] md:hidden"
                >
                    <svg x-show="!mobileMenuOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Mobile Menu Drawer --}}
            <div
                x-show="mobileMenuOpen"
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-2"
                class="border-t border-slate-200/70 bg-white/90 px-4 pb-4 pt-3 backdrop-blur-md md:hidden"
            >
                <a
                    href="{{ route('products.index') }}"
                    class="btn-apple flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('products.*') ? 'bg-indigo-600/10 text-indigo-700' : 'text-slate-700 hover:bg-slate-900/5' }}"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                    Produk
                </a>

                <div class="mt-3 border-t border-slate-200/60 pt-3">
                    <div class="flex items-center gap-3 px-3 pb-2">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-sm font-semibold text-white">
                            {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button
                            type="submit"
                            class="btn-apple flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-rose-600 hover:bg-rose-500/10 active:scale-[0.98]"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-7 sm:px-6 sm:py-8 lg:px-8">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="border-t border-slate-200/70 bg-white/60">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-5 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
                <p>&copy; {{ date('Y') }} <span class="font-semibold text-slate-700">RksShop</span>. Panel Admin E-Commerce.</p>
                <p>Dibangun dengan Laravel 13, Tailwind CSS, dan Alpine.js</p>
            </div>
        </footer>
    </div>

    <x-toast />
    @stack('scripts')
</body>
</html>
