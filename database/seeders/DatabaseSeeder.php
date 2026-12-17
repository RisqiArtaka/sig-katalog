<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Information;
use App\Models\Product;
use App\Models\UmkmProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Pengurus Paguyuban Pesindon',
            'email' => 'admin@pesindon.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $categories = [
            ['nama' => 'Batik Tulis', 'desk' => 'Batik asli buatan tangan menggunakan canting tulis dengan nilai seni tinggi.'],
            ['nama' => 'Batik Cap', 'desk' => 'Batik yang diproses menggunakan canting cap tembaga khas Pekalongan.'],
            ['nama' => 'Batik Kombinasi', 'desk' => 'Perpaduan teknik cap dan tulis tangan untuk detail motif yang kaya.'],
            ['nama' => 'Batik Sogan & Klasik', 'desk' => 'Motif klasik bernuansa cokelat sogan khas pesisir Jawa.'],
            ['nama' => 'Kain & Bahan Batik', 'desk' => 'Lembaran kain katun primisima maupun sutra siap jahit.'],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[] = Category::create([
                'nama_kategori' => $cat['nama'],
                'slug' => Str::slug($cat['nama']),
                'deskripsi' => $cat['desk'],
            ]);
        }

        $umkm1User = User::create([
            'name' => 'H. Ahmad Sudrajat',
            'email' => 'pesindonjaya@pesindon.id',
            'password' => Hash::make('password123'),
            'role' => 'umkm',
            'status' => 'approved',
        ]);

        $umkm1 = UmkmProfile::create([
            'user_id' => $umkm1User->id,
            'nama_toko' => 'Batik Pesindon Jaya',
            'deskripsi' => 'Sentra produksi batik tulis dan kombinasi khas Kampung Batik Pesindon sejak 1998. Menerima pesanan seragam dan eceran.',
            'alamat' => 'Jl. Hayam Wuruk Gg. 4 No. 12, Kampung Batik Pesindon, Pekalongan Barat',
            'latitude' => -6.89045000,
            'longitude' => 109.67115000,
            'no_whatsapp' => '081234567890',
            'link_shopee' => 'https://shopee.co.id',
        ]);

        Product::create([
            'umkm_profile_id' => $umkm1->id,
            'category_id' => $catModels[0]->id,
            'nama_produk' => 'Kain Batik Tulis Jlamprang Pesindon',
            'slug' => 'kain-batik-tulis-jlamprang-pesindon-' . Str::random(5),
            'harga' => 450000,
            'deskripsi' => 'Kain batik tulis motif Jlamprang asli Pekalongan menggunakan bahan katun primisima halus ukuran 2.4m x 1.15m. Pewarnaan alami tahan luntur.',
            'status_moderasi' => 'aktif',
        ]);

        Product::create([
            'umkm_profile_id' => $umkm1->id,
            'category_id' => $catModels[2]->id,
            'nama_produk' => 'Kemeja Batik Kombinasi Buketan',
            'slug' => 'kemeja-batik-kombinasi-buketan-' . Str::random(5),
            'harga' => 275000,
            'deskripsi' => 'Kemeja pria lengan panjang motif Buketan Pekalongan berlapis furing hero adem.',
            'status_moderasi' => 'aktif',
        ]);

        $umkm2User = User::create([
            'name' => 'Siti Aminah',
            'email' => 'galerisekar@pesindon.id',
            'password' => Hash::make('password123'),
            'role' => 'umkm',
            'status' => 'approved',
        ]);

        $umkm2 = UmkmProfile::create([
            'user_id' => $umkm2User->id,
            'nama_toko' => 'Galeri Batik Sekar Arum',
            'deskripsi' => 'Menyediakan koleksi batik cap kontemporer, outer wanita, dan daster batik premium khas Pesindon.',
            'alamat' => 'Jl. Pesindon Raya No. 28, Kel. Bendan Kergon, Pekalongan Barat',
            'latitude' => -6.89112000,
            'longitude' => 109.67198000,
            'no_whatsapp' => '085712345678',
            'link_shopee' => 'https://shopee.co.id',
        ]);

        Product::create([
            'umkm_profile_id' => $umkm2->id,
            'category_id' => $catModels[1]->id,
            'nama_produk' => 'Kain Batik Cap Encim Modern',
            'slug' => 'kain-batik-cap-encim-modern-' . Str::random(5),
            'harga' => 165000,
            'deskripsi' => 'Batik cap warna cerah khas pesisir Pekalongan, cocok untuk busana kerja maupun acara formal.',
            'status_moderasi' => 'aktif',
        ]);

        $umkmPendingUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'batikbaru@pesindon.id',
            'password' => Hash::make('password123'),
            'role' => 'umkm',
            'status' => 'pending',
        ]);

        UmkmProfile::create([
            'user_id' => $umkmPendingUser->id,
            'nama_toko' => 'Batik Tulis Putra Pesindon',
            'deskripsi' => 'Pengrajin rumahan batik tulis motif tujuh rupa.',
            'alamat' => 'Gg. Pesindon 2 No. 5, Pekalongan',
            'latitude' => -6.89080000,
            'longitude' => 109.67080000,
            'no_whatsapp' => '089611223344',
        ]);

        Information::create([
            'user_id' => $admin->id,
            'judul' => 'Selamat Datang di Wisata Belanja Kampung Batik Pesindon Pekalongan',
            'slug' => 'selamat-datang-di-wisata-belanja-kampung-batik-pesindon',
            'konten' => "Kampung Batik Pesindon merupakan salah satu sentra industri batik tertua dan paling ikonik di Kota Pekalongan. Melalui platform SIG-Katalog ini, wisatawan dan masyarakat dapat menelusuri titik lokasi showroom pengrajin secara presisi, melihat koleksi unggulan tiap toko, serta terhubung langsung dengan pengrajin melalui WhatsApp maupun Shopee.\n\nSeluruh UMKM yang terdaftar telah terverifikasi keanggotaannya oleh Pengurus Paguyuban Kampung Batik Pesindon untuk menjamin keaslian produk batik Pekalongan.",
            'is_published' => true,
        ]);
    }
}