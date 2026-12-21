<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed data produk contoh realistis untuk katalog RksShop.
     */
    public function run(): void
    {
        $products = [
            [
                'nama' => 'Kemeja Linen Oversize Putih',
                'harga' => 185000,
                'deskripsi' => 'Kemeja berbahan katun linen adem dengan potongan oversize modern. Nyaman dipakai harian maupun semi-formal, tersedia jahitan rapi dan kancing senada.',
                'foto' => null,
            ],
            [
                'nama' => 'Tas Ransel Kanvas Minimalis 20L',
                'harga' => 279000,
                'deskripsi' => 'Ransel kanvas water-repellent berkapasitas 20 liter dengan kompartemen khusus laptop 15,6 inci, saku depan resleting tersembunyi, dan tali bahu empuk.',
                'foto' => null,
            ],
            [
                'nama' => 'Earbuds Wireless ANC Pro',
                'harga' => 449000,
                'deskripsi' => 'Earphone nirkabel dengan fitur Active Noise Cancellation, latensi rendah untuk meeting dan gaming, serta daya tahan baterai hingga 28 jam bersama charging case.',
                'foto' => null,
            ],
            [
                'nama' => 'Tumbler Stainless Vacuum 600ml',
                'harga' => 129000,
                'deskripsi' => 'Botol minum insulated dua lapis berbahan stainless steel food-grade yang menjaga suhu minuman dingin hingga 18 jam dan panas hingga 10 jam.',
                'foto' => null,
            ],
            [
                'nama' => 'Sepatu Sneakers Kasual Suede Abu',
                'harga' => 389000,
                'deskripsi' => 'Sneakers harian dengan kombinasi upper suede sintetis dan mesh bernapas. Outsole karet anti-slip dengan insole empuk untuk pemakaian sepanjang hari.',
                'foto' => null,
            ],
            [
                'nama' => 'Keyboard Mechanical Wireless 75%',
                'harga' => 695000,
                'deskripsi' => 'Keyboard mekanikal compact layout 75% dengan switch tactile halus, koneksi triple-mode (Bluetooth, 2.4GHz, kabel USB-C), serta keycaps PBT double-shot.',
                'foto' => null,
            ],
            [
                'nama' => 'Lampu Meja LED Minimalis Touch',
                'harga' => 159000,
                'deskripsi' => 'Lampu belajar dan kerja LED dengan 3 tingkat temperatur warna (warm, neutral, cool) serta pengaturan kecerahan sentuh yang ramah di mata.',
                'foto' => null,
            ],
            [
                'nama' => 'Dompet Kulit Sintetis Slim RFID',
                'harga' => 95000,
                'deskripsi' => 'Dompet tipis berkapasitas 8 slot kartu dan ruang uang kertas dengan lapisan pelindung RFID. Ringan di saku dan cocok untuk aktivitas sehari-hari.',
                'foto' => null,
            ],
            [
                'nama' => 'Hoodie Fleece Heavyweight Hitam',
                'harga' => 245000,
                'deskripsi' => 'Jaket hoodie berbahan cotton fleece 330 gsm yang lembut dan hangat. Dilengkapi tali serut tebal, saku kanguru, dan rib manset kokoh.',
                'foto' => null,
            ],
            [
                'nama' => 'Stand Laptop Aluminium Ergonomis',
                'harga' => 175000,
                'deskripsi' => 'Penyangga laptop lipat berbahan aluminium alloy kokoh dengan sudut kemiringan ergonomis dan bantalan silikon anti-gores untuk sirkulasi udara optimal.',
                'foto' => null,
            ],
            [
                'nama' => 'Parfum Eau de Parfum Woody Amber 50ml',
                'harga' => 215000,
                'deskripsi' => 'Aroma elegan perpaduan bergamot segar, cedarwood hangat, dan sentuhan amber lembut. Ketahanan aroma hingga 8 jam untuk acara pagi maupun malam.',
                'foto' => null,
            ],
            [
                'nama' => 'Mouse Ergonomis Silent Click USB-C',
                'harga' => 149000,
                'deskripsi' => 'Mouse nirkabel presisi dengan tombol senyap (silent click), pengaturan DPI hingga 2400, serta pengisian daya cepat melalui port USB-C.',
                'foto' => null,
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['nama' => $product['nama']],
                $product
            );
        }
    }
}
