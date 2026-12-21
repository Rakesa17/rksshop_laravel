<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Tampilkan daftar produk dalam grid katalog dengan pencarian dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $products = Product::query()
            ->search($search)
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'search' => $search,
        ]);
    }

    /**
     * Tampilkan form tambah produk baru.
     */
    public function create(): View
    {
        return view('products.create');
    }

    /**
     * Simpan produk baru ke database beserta unggahan foto opsional.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('products', 'public');
        }

        $product = Product::create([
            'nama' => $validated['nama'],
            'harga' => $validated['harga'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto' => $fotoPath,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk "'.$product->nama.'" berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail produk.
     */
    public function show(Product $product): View
    {
        return view('products.show', [
            'product' => $product,
        ]);
    }

    /**
     * Tampilkan form edit produk.
     */
    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
        ]);
    }

    /**
     * Perbarui data produk dan ganti foto lama jika foto baru diunggah.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $fotoPath = $product->foto;

        if ($request->hasFile('foto')) {
            $newFotoPath = $request->file('foto')->store('products', 'public');

            if (filled($product->foto) && Storage::disk('public')->exists($product->foto)) {
                Storage::disk('public')->delete($product->foto);
            }

            $fotoPath = $newFotoPath;
        }

        $product->update([
            'nama' => $validated['nama'],
            'harga' => $validated['harga'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto' => $fotoPath,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk "'.$product->nama.'" berhasil diperbarui.');
    }

    /**
     * Hapus produk beserta file fotonya dari disk public.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $productName = $product->nama;
        $fotoPath = $product->foto;

        $product->delete();

        if (filled($fotoPath) && Storage::disk('public')->exists($fotoPath)) {
            Storage::disk('public')->delete($fotoPath);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk "'.$productName.'" berhasil dihapus.');
    }

    /**
     * Validasi input produk dengan pesan berbahasa Indonesia.
     *
     * @return array<string, mixed>
     */
    protected function validateProduct(Request $request): array
    {
        return $request->validate(
            [
                'nama' => ['required', 'string', 'max:255'],
                'harga' => ['required', 'integer', 'min:1'],
                'deskripsi' => ['nullable', 'string', 'max:5000'],
                'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'nama.required' => 'Nama produk wajib diisi.',
                'nama.string' => 'Nama produk harus berupa teks.',
                'nama.max' => 'Nama produk maksimal 255 karakter.',
                'harga.required' => 'Harga produk wajib diisi.',
                'harga.integer' => 'Harga produk wajib berupa angka bulat positif.',
                'harga.min' => 'Harga produk harus lebih dari 0 (minimal Rp 1).',
                'deskripsi.string' => 'Deskripsi produk harus berupa teks.',
                'deskripsi.max' => 'Deskripsi produk maksimal 5.000 karakter.',
                'foto.image' => 'File foto produk harus berupa gambar.',
                'foto.mimes' => 'Format foto produk harus JPG, JPEG, PNG, atau WEBP.',
                'foto.max' => 'Ukuran foto produk maksimal 2 MB (2.048 KB).',
            ]
        );
    }
}
