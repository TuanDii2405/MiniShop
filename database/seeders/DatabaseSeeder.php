<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'iPhone 15 Pro Max',
            'description' => 'Điện thoại Apple iPhone 15 Pro Max 256GB, chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch.',
            'price' => 34990000,
            'image' => 'https://placehold.co/400x400/1a1a2e/ffffff?text=iPhone+15\nPro+Max&font=roboto',
            'stock' => 25,
        ]);

        Product::create([
            'name' => 'Samsung Galaxy S24 Ultra',
            'description' => 'Điện thoại Samsung Galaxy S24 Ultra 256GB, chip Snapdragon 8 Gen 3, camera 200MP, bút S-Pen tích hợp.',
            'price' => 31990000,
            'image' => 'https://placehold.co/400x400/1428a0/ffffff?text=Galaxy+S24\nUltra&font=roboto',
            'stock' => 30,
        ]);

        Product::create([
            'name' => 'MacBook Air M3',
            'description' => 'Laptop Apple MacBook Air 15 inch M3 chip, 8GB RAM, 256GB SSD, pin 18 giờ sử dụng.',
            'price' => 32990000,
            'image' => 'https://placehold.co/400x400/555555/ffffff?text=MacBook\nAir+M3&font=roboto',
            'stock' => 15,
        ]);

        Product::create([
            'name' => 'Tai nghe AirPods Pro 2',
            'description' => 'Tai nghe Apple AirPods Pro 2 USB-C, chống ồn chủ động, chip H2, chất âm vượt trội.',
            'price' => 6190000,
            'image' => 'https://placehold.co/400x400/e21a1a/ffffff?text=AirPods\nPro+2&font=roboto',
            'stock' => 50,
        ]);

        Product::create([
            'name' => 'iPad Air M2',
            'description' => 'Máy tính bảng Apple iPad Air M2 11 inch, 128GB WiFi, chip M2, màn hình Liquid Retina.',
            'price' => 16990000,
            'image' => 'https://placehold.co/400x400/0d6efd/ffffff?text=iPad\nAir+M2&font=roboto',
            'stock' => 20,
        ]);

        Product::create([
            'name' => 'Xiaomi 14 Ultra',
            'description' => 'Điện thoại Xiaomi 14 Ultra 512GB, chip Snapdragon 8 Gen 3, camera Leica 50MP, sạc nhanh 90W.',
            'price' => 23990000,
            'image' => 'https://placehold.co/400x400/ff6b35/ffffff?text=Xiaomi+14\nUltra&font=roboto',
            'stock' => 18,
        ]);
    }
}
