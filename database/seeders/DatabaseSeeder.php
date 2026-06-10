<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin user
        User::updateOrCreate(
            ['email' => 'admin@toko.com'],
            [
                'name'     => 'Admin Toko',
                'email'    => 'admin@toko.com',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Five categories
        $categories = [
            ['name' => 'Elektronik',    'description' => 'Produk elektronik dan gadget terkini'],
            ['name' => 'Pakaian',       'description' => 'Fashion pria dan wanita'],
            ['name' => 'Makanan',       'description' => 'Produk makanan dan minuman'],
            ['name' => 'Olahraga',      'description' => 'Peralatan dan perlengkapan olahraga'],
            ['name' => 'Kecantikan',    'description' => 'Produk perawatan diri dan kecantikan'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['name' => $cat['name']],
                ['slug' => Str::slug($cat['name']), 'description' => $cat['description']]
            );
        }

        $categoryIds = Category::pluck('id')->toArray();

        // 3. At least 30 dummy products
        $productNames = [
            'Smartphone Samsung A54',   'Earphone Bluetooth TWS',   'Power Bank 20000mAh',
            'Laptop ASUS VivoBook',     'Smartwatch Fitbit Versa',  'Kabel USB-C Braided',
            'Kaos Polos Premium',       'Kemeja Flannel Kotak',     'Celana Jogger Pria',
            'Dress Casual Wanita',      'Jaket Hoodie Unisex',      'Sepatu Sneakers Canvas',
            'Mie Instan Goreng Spesial','Kopi Arabika Tubruk',      'Teh Hijau Herbal',
            'Madu Asli Hutan',          'Snack Keripik Tempe',      'Cokelat Premium Dark',
            'Dumbbell Set 10kg',        'Matras Yoga Anti-Slip',    'Sepatu Running Pria',
            'Topi Gym Breathable',      'Botol Minum Sport 750ml',  'Raket Badminton Pro',
            'Serum Vitamin C Wajah',    'Moisturizer SPF50',        'Lipstik Matte Tahan Lama',
            'Masker Wajah Clay',        'Shampoo Anti Rambut Rontok','Body Lotion Whitening',
            'Headphone Gaming RGB',     'Flash Drive 128GB',        'Mouse Wireless Ergonomis',
        ];

        foreach ($productNames as $index => $name) {
            Product::updateOrCreate(
                ['slug' => Str::slug($name) . '-seed'],
                [
                    'category_id' => $categoryIds[$index % count($categoryIds)],
                    'name'        => $name,
                    'slug'        => Str::slug($name) . '-seed',
                    'description' => 'Deskripsi produk ' . $name . '. Kualitas terjamin dan harga terjangkau.',
                    'price'       => rand(15000, 1500000),
                    'stock'       => rand(10, 200),
                    'is_active'   => true,
                ]
            );
        }
    }
}
