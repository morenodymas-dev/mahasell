<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Store;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Super Admin
        User::create([
            'name' => 'Super Admin Mahasell',
            'email' => 'superadmin@mahasell.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
        ]);

        // 2. Akun Admin
        User::create([
            'name' => 'Admin Bogor',
            'email' => 'admin@mahasell.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 3. Akun User Penjual (Sampel Area IPB Dramaga, Bogor)
        $seller = User::create([
            'name' => 'Budi Mahasiswa IPB',
            'email' => 'budi@mahasell.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // 4. Akun User Pembeli
        User::create([
            'name' => 'Siti Pembeli',
            'email' => 'siti@mahasell.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // 5. Kategori Produk
        $categories = [
            'Elektronik',
            'Perlengkapan Kuliah',
            'Makanan & Minuman',
            'Fashion',
            'Merchandise Kampus',
            'Kreatif Mahasiswa',
            'Danusan',
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
            ]);
        }

        // 6. Sampel Toko di Dramaga Bogor (-6.5540, 106.7235)
        $store = Store::create([
            'user_id' => $seller->id,
            'name' => 'Danusan Himpunan IPB',
            'slug' => 'danusan-himpunan-ipb',
            'description' => 'Jual risol mayo & buku kuliah bekas area Dramaga Bogor.',
            'area_name' => 'Dramaga, Kab. Bogor',
            'latitude' => -6.55400000,
            'longitude' => 106.72350000,
            'is_danusan' => true,
            'danusan_purpose' => 'Dana Kegiatan Seminar Nasional Kampus',
        ]);

        // 7. Sampel Produk
        Product::create([
            'store_id' => $store->id,
            'category_id' => 7, // Danusan
            'name' => 'Risol Mayo Spesial (Isi 3)',
            'slug' => 'risol-mayo-spesial-isi-3',
            'description' => 'Risol mayo hangat siap COD sekitar Gerbang IPB Dramaga & Babakan.',
            'price' => 15000,
            'stock' => 20,
            'condition' => 'baru',
        ]);

        Product::create([
            'store_id' => $store->id,
            'category_id' => 2, // Perlengkapan Kuliah
            'name' => 'Kalkulator Scientific Casio fx-991EX Bekas',
            'slug' => 'kalkulator-scientific-casio-bekas',
            'description' => 'Pemakaian 2 semester, kondisi mulus 95%, baterai aman.',
            'price' => 185000,
            'stock' => 1,
            'condition' => 'bekas',
        ]);
    }
}