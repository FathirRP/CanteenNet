<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Setting;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Disable FK checks, truncate, re-enable
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Menu::truncate();
        Category::truncate();
        Store::truncate();
        User::truncate();
        Setting::truncate();
        DB::table('store_deposits')->truncate();
        DB::table('withdrawal_requests')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // ─── Settings ───
        Setting::setValue('admin_tax_percent', '12', 'Persentase Pajak/Layanan Admin (%)');

        // ─── Admin User ───
        User::create([
            'name' => 'Admin CanteenNet',
            'email' => 'admin@canteennet.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        // ─── Sample Customers ───
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '081298765432',
            'address' => 'Jl. Merdeka No. 10',
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '081312345678',
            'address' => 'Jl. Sudirman No. 5',
        ]);

        // ─── Stores / Kantin ───
        $store1 = Store::create([
            'name' => 'Kantin Bu Sari',
            'slug' => 'kantin-bu-sari',
            'description' => 'Kantin dengan masakan rumahan yang lezat dan harga terjangkau.',
            'location' => 'Gedung A - Lantai 1',
            'is_active' => true,
        ]);

        $store2 = Store::create([
            'name' => 'Kantin Pak Joko',
            'slug' => 'kantin-pak-joko',
            'description' => 'Spesialis makanan ringan dan aneka gorengan.',
            'location' => 'Gedung B - Lantai 1',
            'is_active' => true,
        ]);

        $store3 = Store::create([
            'name' => 'Kedai Minuman Ibu Dewi',
            'slug' => 'kedai-minuman-ibu-dewi',
            'description' => 'Aneka minuman segar dan dessert pilihan.',
            'location' => 'Gedung A - Lantai 2',
            'is_active' => true,
        ]);

        // ─── Seller Users ───
        User::create([
            'name' => 'Bu Sari',
            'email' => 'busari@canteennet.com',
            'password' => Hash::make('ghty67 '),
            'role' => 'seller',
            'phone' => '081200001111',
            'store_id' => $store1->id,
        ]);

        User::create([
            'name' => 'Pak Joko',
            'email' => 'pakjoko@canteennet.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'phone' => '081200002222',
            'store_id' => $store2->id,
        ]);

        User::create([
            'name' => 'Ibu Dewi',
            'email' => 'ibudewi@canteennet.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'phone' => '081200003333',
            'store_id' => $store3->id,
        ]);

        // ─── Categories ───
        $makananBerat = Category::create([
            'name' => 'Makanan Berat',
            'slug' => 'makanan-berat',
            'description' => 'Nasi, lauk pauk, dan makanan utama lainnya.',
            'is_active' => true,
        ]);

        $makananRingan = Category::create([
            'name' => 'Makanan Ringan',
            'slug' => 'makanan-ringan',
            'description' => 'Snack dan camilan.',
            'is_active' => true,
        ]);

        $minuman = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
            'description' => 'Berbagai pilihan minuman segar.',
            'is_active' => true,
        ]);

        $dessert = Category::create([
            'name' => 'Dessert',
            'slug' => 'dessert',
            'description' => 'Hidangan penutup dan makanan manis.',
            'is_active' => true,
        ]);

        // ─── Menu Items ───
        $heavyFoods = [
            ['name' => 'Nasi Goreng Spesial', 'price' => 15000, 'description' => 'Nasi goreng dengan telur, ayam suwir, kerupuk, dan acar.', 'image' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=600&h=400&fit=crop'],
            ['name' => 'Mie Goreng Jawa', 'price' => 13000, 'description' => 'Mie goreng bumbu Jawa dengan sayuran dan telur.', 'image' => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=600&h=400&fit=crop'],
            ['name' => 'Nasi Ayam Geprek', 'price' => 17000, 'description' => 'Ayam goreng tepung geprek dengan sambal pedas level 1-5.', 'image' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=600&h=400&fit=crop'],
            ['name' => 'Nasi Rendang', 'price' => 20000, 'description' => 'Nasi putih dengan rendang daging sapi empuk.', 'image' => 'https://images.unsplash.com/photo-1574653853027-5382a3d23a15?w=600&h=400&fit=crop'],
            ['name' => 'Soto Ayam', 'price' => 14000, 'description' => 'Soto ayam kuah bening dengan bihun, tauge, dan seledri.', 'image' => 'https://images.unsplash.com/photo-1569058242567-93de6f36f8eb?w=600&h=400&fit=crop'],
            ['name' => 'Nasi Uduk Komplit', 'price' => 16000, 'description' => 'Nasi uduk dengan ayam goreng, tempe orek, dan sambal.', 'image' => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=600&h=400&fit=crop'],
        ];

        foreach ($heavyFoods as $food) {
            Menu::create([
                'category_id' => $makananBerat->id,
                'store_id' => $store1->id,
                'name' => $food['name'],
                'slug' => Str::slug($food['name']),
                'description' => $food['description'],
                'price' => $food['price'],
                'image' => $food['image'],
                'is_available' => true,
            ]);
        }

        $snacks = [
            ['name' => 'Risoles Mayo', 'price' => 5000, 'description' => 'Risoles isi ragout sayuran dengan saus mayo.', 'image' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=600&h=400&fit=crop'],
            ['name' => 'Pastel Goreng', 'price' => 4000, 'description' => 'Pastel renyah isi bihun dan sayuran.', 'image' => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=600&h=400&fit=crop'],
            ['name' => 'Tahu Crispy', 'price' => 3000, 'description' => 'Tahu goreng crispy dengan bumbu tabur.', 'image' => 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=600&h=400&fit=crop'],
            ['name' => 'Kentang Goreng', 'price' => 8000, 'description' => 'French fries dengan saus tomat dan mayones.', 'image' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=600&h=400&fit=crop'],
            ['name' => 'Cireng Isi', 'price' => 5000, 'description' => 'Cireng isi ayam pedas dengan saus sambal.', 'image' => 'https://images.unsplash.com/photo-1606755962773-d324e0a13086?w=600&h=400&fit=crop'],
        ];

        foreach ($snacks as $food) {
            Menu::create([
                'category_id' => $makananRingan->id,
                'store_id' => $store2->id,
                'name' => $food['name'],
                'slug' => Str::slug($food['name']),
                'description' => $food['description'],
                'price' => $food['price'],
                'image' => $food['image'],
                'is_available' => true,
            ]);
        }

        $drinks = [
            ['name' => 'Es Teh Manis', 'price' => 5000, 'description' => 'Teh manis dingin yang menyegarkan.', 'image' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600&h=400&fit=crop'],
            ['name' => 'Es Jeruk', 'price' => 6000, 'description' => 'Jus jeruk segar dengan es batu.', 'image' => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=600&h=400&fit=crop'],
            ['name' => 'Kopi Susu', 'price' => 10000, 'description' => 'Kopi robusta dengan susu kental manis.', 'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600&h=400&fit=crop'],
            ['name' => 'Jus Alpukat', 'price' => 12000, 'description' => 'Jus alpukat creamy dengan susu coklat.', 'image' => 'https://images.unsplash.com/photo-1623065422902-30a2d299bbe4?w=600&h=400&fit=crop'],
            ['name' => 'Air Mineral', 'price' => 3000, 'description' => 'Air mineral kemasan 600ml.', 'image' => 'https://images.unsplash.com/photo-1548839140-29a749e1cf4d?w=600&h=400&fit=crop'],
            ['name' => 'Es Campur', 'price' => 10000, 'description' => 'Es campur dengan buah-buahan segar, cincau, dan susu.', 'image' => 'https://images.unsplash.com/photo-1570831739435-6601aa3fa4fb?w=600&h=400&fit=crop'],
        ];

        foreach ($drinks as $food) {
            Menu::create([
                'category_id' => $minuman->id,
                'store_id' => $store3->id,
                'name' => $food['name'],
                'slug' => Str::slug($food['name']),
                'description' => $food['description'],
                'price' => $food['price'],
                'image' => $food['image'],
                'is_available' => true,
            ]);
        }

        $desserts = [
            ['name' => 'Puding Coklat', 'price' => 6000, 'description' => 'Puding coklat lembut dengan saus vanilla.', 'image' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=600&h=400&fit=crop'],
            ['name' => 'Pisang Goreng Keju', 'price' => 7000, 'description' => 'Pisang goreng crispy dengan taburan keju.', 'image' => 'https://images.unsplash.com/photo-1600326145308-d3d42bfb3710?w=600&h=400&fit=crop'],
            ['name' => 'Roti Bakar Coklat', 'price' => 8000, 'description' => 'Roti bakar dengan isian coklat dan keju.', 'image' => 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=600&h=400&fit=crop'],
        ];

        foreach ($desserts as $food) {
            Menu::create([
                'category_id' => $dessert->id,
                'store_id' => $store3->id,
                'name' => $food['name'],
                'slug' => Str::slug($food['name']),
                'description' => $food['description'],
                'price' => $food['price'],
                'image' => $food['image'],
                'is_available' => true,
            ]);
        }
    }
}
