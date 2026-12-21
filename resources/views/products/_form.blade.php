@php
    $isEdit = isset($product);
    $existingFotoUrl = $isEdit ? $product->foto_url : null;
@endphp

@if ($errors->any())
    <div class="mb-6 rounded-xl border border-[#EED8D8] bg-[#FBF3F3] p-4 text-sm text-[#8E2B2B]" role="alert">
        <div class="flex items-start gap-2.5">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#8E2B2B]" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
            <div>
                <p class="font-semibold">Mohon periksa kembali data yang Anda masukkan:</p>
                <ul class="mt-1 list-inside list-disc space-y-0.5 text-[#7F1D2D]/90">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    {{-- Main Fields --}}
    <div class="space-y-5 lg:col-span-7">
        {{-- Nama Produk --}}
        <div>
            <label for="nama" class="block text-xs font-medium tracking-[0.02em] text-[#5C554C]">
                Nama Produk <span class="text-[#8E2B2B]">*</span>
            </label>
            <input
                id="nama"
                name="nama"
                type="text"
                value="{{ old('nama', $isEdit ? $product->nama : '') }}"
                required
                placeholder="Contoh: Kemeja Linen Oversize Putih"
                class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#18181B] shadow-[0_1px_2px_rgba(24,24,27,0.03)] transition-[border-color,box-shadow,background-color] duration-180 placeholder:text-[#9A9082] focus:outline-none focus:ring-2 {{ $errors->has('nama') ? 'border-[#D9A7A7] bg-[#FBF3F3]/60 focus:border-[#8E2B2B] focus:ring-[#8E2B2B]/15' : 'border-[#E6E0D6] bg-white focus:border-[#A88952] focus:ring-[#A88952]/20' }}"
            >
            @error('nama')
                <p class="mt-1.5 text-xs font-medium text-[#8E2B2B]">{{ $message }}</p>
            @enderror
        </div>

        {{-- Harga (Rupiah) --}}
        <div
            x-data="{
                harga: @js((string) old('harga', $isEdit ? $product->harga : '')),
                formatRupiah(value) {
                    const num = parseInt(String(value).replace(/[^\d]/g, ''), 10);
                    if (isNaN(num) || num <= 0) return '';
                    return 'Rp ' + num.toLocaleString('id-ID');
                }
            }"
        >
            <label for="harga" class="block text-xs font-medium tracking-[0.02em] text-[#5C554C]">
                Harga (Rupiah) <span class="text-[#8E2B2B]">*</span>
            </label>
            <div class="relative mt-1.5">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-normal text-[#6E665C]">
                    Rp
                </span>
                <input
                    id="harga"
                    name="harga"
                    type="number"
                    min="1"
                    step="1"
                    x-model="harga"
                    value="{{ old('harga', $isEdit ? $product->harga : '') }}"
                    required
                    placeholder="150000"
                    class="block w-full rounded-xl border py-2.5 pl-11 pr-3.5 text-sm tabular-nums text-[#18181B] shadow-[0_1px_2px_rgba(24,24,27,0.03)] transition-[border-color,box-shadow,background-color] duration-180 placeholder:text-[#9A9082] focus:outline-none focus:ring-2 {{ $errors->has('harga') ? 'border-[#D9A7A7] bg-[#FBF3F3]/60 focus:border-[#8E2B2B] focus:ring-[#8E2B2B]/15' : 'border-[#E6E0D6] bg-white focus:border-[#A88952] focus:ring-[#A88952]/20' }}"
                >
            </div>
            <div class="mt-1.5 flex items-center justify-between text-xs">
                <span class="text-[#857C70]">Masukkan angka bulat tanpa titik atau koma.</span>
                <span
                    x-show="formatRupiah(harga)"
                    x-cloak
                    x-text="'Pratinjau: ' + formatRupiah(harga)"
                    class="font-semibold text-[#7C6032]"
                ></span>
            </div>
            @error('harga')
                <p class="mt-1.5 text-xs font-medium text-[#8E2B2B]">{{ $message }}</p>
            @enderror
        </div>

        {{-- Deskripsi --}}
        <div>
            <label for="deskripsi" class="block text-xs font-medium tracking-[0.02em] text-[#5C554C]">
                Deskripsi Produk
                <span class="ml-1 font-normal text-[#857C70]">(opsional)</span>
            </label>
            <textarea
                id="deskripsi"
                name="deskripsi"
                rows="6"
                placeholder="Tuliskan spesifikasi, bahan, ukuran, atau keunggulan produk..."
                class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm leading-relaxed text-[#18181B] shadow-[0_1px_2px_rgba(24,24,27,0.03)] transition-[border-color,box-shadow,background-color] duration-180 placeholder:text-[#9A9082] focus:outline-none focus:ring-2 {{ $errors->has('deskripsi') ? 'border-[#D9A7A7] bg-[#FBF3F3]/60 focus:border-[#8E2B2B] focus:ring-[#8E2B2B]/15' : 'border-[#E6E0D6] bg-white focus:border-[#A88952] focus:ring-[#A88952]/20' }}"
            >{{ old('deskripsi', $isEdit ? $product->deskripsi : '') }}</textarea>
            @error('deskripsi')
                <p class="mt-1.5 text-xs font-medium text-[#8E2B2B]">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Image Upload & Live Preview --}}
    <div
        x-data="{
            existingUrl: @js($existingFotoUrl),
            previewUrl: null,
            fileName: '',
            fileSize: '',
            isDragging: false,
            imageError: '',
            handleFile(file) {
                this.imageError = '';
                if (!file) {
                    this.resetPreview();
                    return;
                }
                const allowed = ['image/jpeg', 'image/png', 'image/webp'];
                if (!allowed.includes(file.type)) {
                    this.imageError = 'Format file tidak didukung. Gunakan JPG, JPEG, PNG, atau WEBP.';
                    return;
                }
                if (file.size > 2 * 1024 * 1024) {
                    this.imageError = 'Ukuran file melebihi batas 2 MB.';
                    return;
                }
                this.fileName = file.name;
                this.fileSize = (file.size / 1024 < 1024)
                    ? Math.round(file.size / 1024) + ' KB'
                    : (file.size / (1024 * 1024)).toFixed(2) + ' MB';

                const reader = new FileReader();
                reader.onload = (e) => {
                    this.previewUrl = e.target.result;
                };
                reader.readAsDataURL(file);
            },
            onInputChange(event) {
                this.handleFile(event.target.files[0]);
            },
            resetPreview() {
                this.previewUrl = null;
                this.fileName = '';
                this.fileSize = '';
                this.imageError = '';
                if (this.$refs.fotoInput) {
                    this.$refs.fotoInput.value = '';
                }
            },
            onDrop(event) {
                this.isDragging = false;
                const files = event.dataTransfer.files;
                if (files && files.length > 0) {
                    const dt = new DataTransfer();
                    dt.items.add(files[0]);
                    this.$refs.fotoInput.files = dt.files;
                    this.handleFile(files[0]);
                }
            }
        }"
        class="lg:col-span-5"
    >
        <label for="foto" class="block text-xs font-medium tracking-[0.02em] text-[#5C554C]">
            Foto Produk
            <span class="ml-1 font-normal text-[#857C70]">(opsional)</span>
        </label>

        {{-- Preview Frame --}}
        <div
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
            @drop.prevent="onDrop($event)"
            :class="isDragging ? 'border-[#A88952] bg-[#F6F0E6]/70' : 'border-[#E0D8CB] bg-[#F7F5F2]/80'"
            class="mt-1.5 overflow-hidden rounded-2xl border-2 border-dashed p-4 transition-[border-color,background-color] duration-180"
        >
            <div class="relative aspect-[4/3] w-full overflow-hidden rounded-xl border border-[#E6E0D6] bg-white">
                <template x-if="previewUrl">
                    <img :src="previewUrl" alt="Pratinjau foto baru" class="h-full w-full object-cover">
                </template>
                <template x-if="!previewUrl && existingUrl">
                    <img :src="existingUrl" alt="Foto produk saat ini" class="h-full w-full object-cover">
                </template>
                <template x-if="!previewUrl && !existingUrl">
                    <div class="flex h-full w-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-[#F3EFE8] to-[#E9E2D7] px-4 text-center">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/70 text-[#9A9082]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.4" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-[#5C554C]">Pratinjau foto akan tampil di sini</p>
                        <p class="text-xs text-[#857C70]">Seret file gambar ke area ini atau klik tombol pilih</p>
                    </div>
                </template>

                <span
                    x-show="previewUrl"
                    x-cloak
                    class="absolute left-3 top-3 rounded-lg border border-[#D4B886]/35 bg-[#18181B]/90 px-2.5 py-1 text-[11px] font-medium text-[#D4B886] shadow-sm backdrop-blur-xs"
                >
                    Pratinjau Foto Baru
                </span>
                <span
                    x-show="!previewUrl && existingUrl"
                    x-cloak
                    class="absolute left-3 top-3 rounded-lg bg-[#18181B]/75 px-2.5 py-1 text-[11px] font-medium text-[#FAF8F5] backdrop-blur-xs"
                >
                    Foto Saat Ini
                </span>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                <input
                    x-ref="fotoInput"
                    id="foto"
                    name="foto"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    @change="onInputChange($event)"
                    class="sr-only"
                >
                <label
                    for="foto"
                    class="btn-apple inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#E2DBD0] bg-white px-3.5 py-2 text-xs font-semibold text-[#3F3A34] shadow-[0_1px_2px_rgba(24,24,27,0.03)] hover:bg-[#F5F1EB] active:scale-[0.97]"
                >
                    <svg class="h-4 w-4 text-[#A88952]" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                    </svg>
                    <span x-text="previewUrl ? 'Ganti Foto' : (existingUrl ? 'Unggah Foto Baru' : 'Pilih Foto')"></span>
                </label>

                <button
                    type="button"
                    x-show="previewUrl"
                    x-cloak
                    @click="resetPreview()"
                    class="btn-apple inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-medium text-[#8E2B2B] hover:bg-[#FBF3F3]"
                >
                    Batalkan pilihan
                </button>
            </div>

            <p x-show="fileName" x-cloak class="mt-2 truncate text-xs text-[#5C554C]">
                File dipilih: <span class="font-medium text-[#18181B]" x-text="fileName"></span>
                (<span x-text="fileSize"></span>)
            </p>
            <p class="mt-2 text-xs text-[#857C70]">
                Format yang didukung: JPG, JPEG, PNG, WEBP. Ukuran maksimal 2 MB.
                @if ($isEdit && $existingFotoUrl)
                    Kosongkan jika tetap ingin menggunakan foto saat ini.
                @endif
            </p>
            <p x-show="imageError" x-cloak x-text="imageError" class="mt-1.5 text-xs font-medium text-[#8A6C39]"></p>
        </div>

        @error('foto')
            <p class="mt-1.5 text-xs font-medium text-[#8E2B2B]">{{ $message }}</p>
        @enderror
    </div>
</div>

{{-- Action Buttons --}}
<div class="mt-8 flex flex-col-reverse gap-2.5 border-t border-[#EFEAE1] pt-6 sm:flex-row sm:items-center sm:justify-end">
    <a
        href="{{ route('products.index') }}"
        class="btn-apple inline-flex items-center justify-center rounded-xl border border-[#E2DBD0] bg-white px-5 py-2.5 text-sm font-medium text-[#3F3A34] hover:bg-[#F5F1EB] active:scale-[0.97]"
    >
        Batal
    </a>
    <button
        type="submit"
        class="btn-apple inline-flex items-center justify-center gap-2 rounded-xl bg-[#18181B] px-5 py-2.5 text-sm font-medium tracking-[0.01em] text-[#FAF8F5] shadow-sm shadow-[#18181B]/10 hover:bg-[#27272A] focus:outline-none focus:ring-2 focus:ring-[#A88952]/40 focus:ring-offset-2 active:scale-[0.97]"
    >
        <svg class="h-4 w-4 text-[#D4B886]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
        </svg>
        {{ $submitLabel }}
    </button>
</div>
