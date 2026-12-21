# RksShop — Panel Admin E-Commerce (Laravel 13)

Aplikasi web panel admin e-commerce **RksShop** untuk mengelola katalog produk secara lengkap (CRUD), dilengkapi autentikasi session berbahasa Indonesia, pencarian produk, pagination, unggah gambar dengan pratinjau langsung, serta antarmuka responsif menggunakan **Tailwind CSS v4** dan **Alpine.js**.

---

## Fitur Utama

### Autentikasi Pengguna (Session)
- **Login & Register** dengan validasi server-side berbahasa Indonesia, hash password otomatis (`hashed` cast), proteksi **CSRF**, regenerasi session, dan pembatasan percobaan login (*rate limiting*).
- **Logout** aman menggunakan metode `POST` disertai invalidasi session dan regenerasi token CSRF.
- Proteksi seluruh halaman manajemen produk dengan middleware `auth` serta halaman login/register dengan middleware `guest`.

> **Catatan Kompatibilitas Paket Autentikasi:** `laravel/breeze` `v2.4.3` mendukung komponen PHP Laravel 13 (`^12.0|^13.0`), namun template Blade bawaannya masih mengasumsikan konfigurasi Tailwind CSS v3 (`tailwind.config.js`, `@tailwindcss/forms`) dan teks berbahasa Inggris. Karena proyek ini menggunakan **Tailwind CSS v4** (`@tailwindcss/vite`) dan **Vite 8**, autentikasi session dibuat secara langsung (*custom native auth*) dengan Blade, Tailwind CSS v4, dan Alpine.js agar bersih, aman, berbahasa Indonesia penuh, dan tanpa bentrok dependensi.

### CRUD Produk Lengkap
- **Daftar Produk (`index`)**:
  - Ringkasan KPI katalog (Total Produk, Total Nilai Katalog, Produk Berfoto).
  - Tampilan responsif: tabel rapi di desktop dan kartu adaptif di mobile.
  - Menampilkan thumbnail foto (dengan fallback visual rapi jika foto belum ada/file tidak ditemukan), nama produk, harga format Rupiah (`Rp 150.000`), ringkasan deskripsi, dan tombol aksi (`Detail`, `Edit`, `Hapus`).
  - Fitur **pencarian** berdasarkan nama produk (`search`) dan **pagination** berbahasa Indonesia yang mempertahankan query pencarian.
  - **Empty state** informatif ketika katalog masih kosong atau hasil pencarian tidak ditemukan.
  - **Toast/alert flash message** otomatis menghilang halus menggunakan Alpine.js saat produk ditambah, diubah, atau dihapus.
- **Tambah Produk (`create` & `store`)**:
  - Form input: `nama`, `harga` (dengan pratinjau format Rupiah langsung via Alpine.js), `deskripsi`, dan `foto` (opsional).
  - Validasi server-side berbahasa Indonesia: nama wajib diisi, harga wajib angka bulat positif, foto opsional namun jika diisi wajib berupa gambar (`jpg/jpeg/png/webp`, maks `2048` KB).
  - Input sebelumnya tetap dipertahankan dengan `old()` ketika validasi gagal.
  - **Pratinjau gambar langsung** sebelum diunggah menggunakan Alpine.js (mendukung klik pilih maupun drag-and-drop).
- **Detail Produk (`show`)**:
  - Halaman ringkas untuk melihat foto ukuran penuh, harga Rupiah, deskripsi lengkap, serta waktu pembuatan dan pembaruan data.
- **Unggah & Penyimpanan Gambar**:
  - File disimpan di `storage/app/public/products` menggunakan `store('products', 'public')`.
  - Ditampilkan melalui `asset('storage/' . $product->foto)` setelah menjalankan `php artisan storage:link`, dengan pengecekan keberadaan file di disk `public` dan fallback visual tanpa *broken image*.
- **Edit Produk (`edit` & `update`)**:
  - Form otomatis terisi data saat ini menggunakan `old('...', $product->...)` lengkap dengan pratinjau foto lama.
  - Jika mengunggah foto baru, foto baru disimpan dan foto lama otomatis dihapus dari disk `public`. Jika tidak mengunggah foto baru, foto lama tetap dipertahankan.
- **Hapus Produk (`destroy`)**:
  - Menggunakan **modal konfirmasi hapus Alpine.js** (bukan `confirm()` bawaan browser).
  - Saat dikonfirmasi, data produk dihapus dari database sekaligus file fotonya dihapus dari disk `public`.

---

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13 (`laravel/framework` v13)
- **Database:** MySQL (`DB_DATABASE=RksShop`)
- **Frontend:** Blade Templating, Tailwind CSS v4 (`@tailwindcss/vite`), Alpine.js, Vite 8
- **Penyimpanan File:** Laravel Filesystem (`public` disk)

---

## Struktur Database

Tabel `products`:

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | `bigint unsigned` (PK) | Auto increment |
| `nama` | `varchar(255)` | Nama produk (wajib) |
| `harga` | `bigint unsigned` | Harga dalam satuan Rupiah (angka bulat positif) |
| `deskripsi` | `text` (nullable) | Deskripsi detail produk |
| `foto` | `varchar(255)` (nullable) | Path relatif di disk `public` (contoh: `products/xxx.jpg`) |
| `created_at` | `timestamp` | Waktu pembuatan |
| `updated_at` | `timestamp` | Waktu pembaruan terakhir |

---

## Panduan Instalasi Lokal

1. **Clone / buka folder proyek**
   ```bash
   cd rksshop_laravel
   ```

2. **Install dependensi PHP dan JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Salin file environment**
   ```bash
   cp .env.example .env
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Atur koneksi database MySQL pada `.env`**
   Pastikan database MySQL `RksShop` sudah dibuat, lalu sesuaikan kredensial di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=8889
   DB_DATABASE=RksShop
   DB_USERNAME=root
   DB_PASSWORD=root
   ```
   *(Catatan: sesuaikan `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD` dengan konfigurasi MySQL/MAMP lokal Anda. File `.env` sudah terdaftar di `.gitignore`.)*

6. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate --seed
   ```

7. **Buat symbolic link storage**
   ```bash
   php artisan storage:link
   ```

8. **Build aset frontend**
   ```bash
   npm run build
   ```

9. **Jalankan server pengembangan lokal**
   ```bash
   php artisan serve
   ```
   Buka aplikasi di browser melalui `http://127.0.0.1:8000`.

---

## Akun Demo

Setelah menjalankan `php artisan migrate --seed`, Anda dapat masuk menggunakan akun admin berikut (atau membuat akun baru melalui halaman **Daftar**):

| Field | Nilai |
| --- | --- |
| **Email** | `admin@rksshop.test` |
| **Password** | `password123` |

Seeder juga memasukkan **12 produk contoh realistis** lengkap dengan harga Rupiah dan deskripsi bahasa Indonesia (menggunakan tampilan fallback visual rapi karena belum memiliki file foto).

---

## Perintah Pengujian

Jalankan automated feature test dengan:

```bash
php artisan test
```

---

## Screenshot Aplikasi

Simpan tangkapan layar aplikasi ke dalam folder [`screenshots/`](screenshots/), lalu ganti/sesuaikan nama file di bawah ini bila diperlukan:

### 1. Halaman Login & Register
![Halaman Login](screenshots/login.png)

### 2. Daftar Produk (Desktop & Pencarian)
![Daftar Produk](screenshots/products-index.png)

### 3. Tambah Produk & Pratinjau Foto
![Tambah Produk](screenshots/products-create.png)

### 4. Edit Produk
![Edit Produk](screenshots/products-edit.png)

### 5. Modal Konfirmasi Hapus
![Modal Konfirmasi Hapus](screenshots/products-delete-modal.png)

### 6. Tampilan Responsif Mobile
![Tampilan Mobile](screenshots/mobile-view.png)
