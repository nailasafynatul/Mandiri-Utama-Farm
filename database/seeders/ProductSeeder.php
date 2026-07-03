<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Kategori Induk
        $kategoriTernak = Category::create([
            'name' => 'Hewan Ternak',
            'slug' => 'hewan-ternak',
            'description' => 'Koleksi hewan ternak hidup sehat, bersertifikat, dan siap dibudidayakan.'
        ]);

        $kategoriPakan = Category::create([
            'name' => 'Pakan & Suplemen',
            'slug' => 'pakan-dan-suplemen',
            'description' => 'Nutrisi pakan konsentrat, silase, dan vitamin booster untuk mempercepat pertumbuhan ternak.'
        ]);

        $kategoriSusu = Category::create([
            'name' => 'Susu & Olahan',
            'slug' => 'susu-dan-olahan',
            'description' => 'Produk segar konsumsi harian hasil perahan langsung dari peternakan.'
        ]);

        // 2. Masukkan Data Produk ke Kategori Hewan Ternak
        Product::create([
            'category_id' => $kategoriTernak->id,
            'name' => 'Sapi Simmental Jantan',
            'slug' => 'sapi-simmental-jantan',
            'description' => 'Sapi potong Simmental unggulan dengan bobot sehat, nafsu makan tinggi, dan terbebas dari PMK (Penyakit Mulut dan Kuku). Cocok untuk penggemukan',
            'price' => 24500000,
            'stock' => 5,
            'weight' => 450000, // 450 Kg dalam satuan gram
            'image_path' => null // Bisa diupdate fotonya nanti via Filament Admin
        ]);

        Product::create([
            'category_id' => $kategoriTernak->id,
            'name' => 'Kambing Etawa Betina Super',
            'slug' => 'kambing-etawa-betina-super',
            'description' => 'Kambing Etawa ras unggul berumur 14 bulan. Sangat produktif untuk dijadikan indukan penghasil susu perah berkualitas tinggi',
            'price' => 3500000,
            'stock' => 12,
            'weight' => 45000, // 45 Kg dalam satuan gram
            'image_path' => null
        ]);

        // 3. Masukkan Data Produk ke Kategori Pakan & Suplemen
        Product::create([
            'category_id' => $kategoriPakan->id,
            'name' => 'Pakan Konsentrat Sapi Penggemukan (50 Kg)',
            'slug' => 'pakan-konsentrat-sapi-penggemukan-50-kg',
            'description' => 'Formulasi pakan kering konsentrat dengan protein kasar minimum 14%. Dirancang khusus untuk mendongkrak ADG (Average Daily Gain) sapi potong.',
            'price' => 275000,
            'stock' => 150,
            'weight' => 50000, // 50 Kg dalam satuan gram
            'image_path' => null
        ]);

        Product::create([
            'category_id' => $kategoriPakan->id,
            'name' => 'Vitamin Booster Cair Organik 1 Liter',
            'slug' => 'vitamin-booster-cair-organik-1-liter',
            'description' => 'Suplemen cair organik untuk dicampur pada air minum ternak. Menjaga imunitas dari stres cuaca ekstrem dan mengoptimalkan penyerapan nutrisi pencernaan.',
            'price' => 85000,
            'stock' => 60,
            'weight' => 1100, // 1.1 Kg (termasuk kemasan botol) dalam gram
            'image_path' => null
        ]);

        // 4. Masukkan Data Produk ke Kategori Susu & Olahan
        Product::create([
            'category_id' => $kategoriSusu->id,
            'name' => 'Susu Sapi Murni Pasteurizer 1 Liter',
            'slug' => 'susu-sapi-murni-pasteurizer-1-liter',
            'description' => 'Susu sapi segar pilihan yang telah melalui proses pasteurisasi higienis tanpa tambahan air, gula, maupun zat pengawet kimia.',
            'price' => 22000,
            'stock' => 40,
            'weight' => 1050, // 1.05 Kg dalam gram
            'image_path' => null
        ]);
    }
}