@if (session('success') || session('error') || session('status'))
    @php
        $type = session('error') ? 'error' : 'success';
        $message = session('error') ?? session('success') ?? session('status');
    @endphp
    <div
        x-data="{
            show: true,
            init() {
                setTimeout(() => { this.show = false }, 4500);
            }
        }"
        x-show="show"
        x-cloak
        x-transition:enter="transition ease-out duration-280"
        x-transition:enter-start="opacity-0 translate-y-2.5 sm:translate-y-0 sm:translate-x-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0 scale-100"
        x-transition:leave="transition ease-in duration-180"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95 translate-y-1"
        role="alert"
        class="fixed bottom-5 right-5 z-50 w-[calc(100%-2.5rem)] max-w-sm rounded-2xl border p-4 shadow-xl shadow-slate-900/10 backdrop-blur-md {{ $type === 'error' ? 'border-rose-200/80 bg-rose-50/90 text-rose-900' : 'border-slate-200/70 bg-white/85 text-slate-900' }}"
    >
        <div class="flex items-start gap-3">
            @if ($type === 'error')
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-rose-500/15 text-rose-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </div>
            @else
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
            @endif

            <div class="min-w-0 flex-1 pt-0.5">
                <p class="text-sm font-semibold {{ $type === 'error' ? 'text-rose-900' : 'text-slate-900' }}">
                    {{ $type === 'error' ? 'Terjadi Kesalahan' : 'Berhasil' }}
                </p>
                <p class="mt-0.5 text-sm {{ $type === 'error' ? 'text-rose-700' : 'text-slate-600' }}">
                    {{ $message }}
                </p>
            </div>

            <button
                type="button"
                @click="show = false"
                aria-label="Tutup notifikasi"
                class="btn-apple shrink-0 rounded-lg p-1 text-slate-400 hover:bg-slate-900/5 hover:text-slate-600 active:scale-[0.94]"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
@endif
