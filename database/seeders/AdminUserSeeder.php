<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Setting;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Artha Store',
            'email' => 'admin@arthastore.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'whatsapp' => '6281234567890',
            'address' => 'Jakarta, Indonesia',
        ]);

        $customer = User::create([
            'name' => 'Customer Test',
            'email' => 'customer@test.com',
            'password' => Hash::make('customer123'),
            'role' => 'customer',
            'phone' => '081234567891',
            'whatsapp' => '6281234567891',
            'address' => 'Bandung, Indonesia',
        ]);

        $categories = [
            ['name' => 'T-Shirt', 'slug' => 't-shirt', 'description' => 'Kaos dan t-shirt berbagai model'],
            ['name' => 'Kemeja', 'slug' => 'kemeja', 'description' => 'Kemeja pria dan wanita'],
            ['name' => 'Hoodie', 'slug' => 'hoodie', 'description' => 'Hoodie dan sweater'],
            ['name' => 'Sweater', 'slug' => 'sweater', 'description' => 'Sweater berbagai bahan'],
            ['name' => 'Jaket', 'slug' => 'jaket', 'description' => 'Jaket pria dan wanita'],
            ['name' => 'Celana', 'slug' => 'celana', 'description' => 'Celana berbagai model'],
            ['name' => 'Pria', 'slug' => 'pria', 'description' => 'Fashion pria'],
            ['name' => 'Wanita', 'slug' => 'wanita', 'description' => 'Fashion wanita'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $products = [
            ['name' => 'Kaos Oversize Premium', 'slug' => 'kaos-oversize-premium', 'sku' => 'AST-001', 'category_id' => 1, 'price' => 89000, 'discount_price' => 69000, 'stock' => 50, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => true, 'status' => 'active'],
            ['name' => 'Kemeja Flannel Kotak', 'slug' => 'kemeja-flannel-kotak', 'sku' => 'AST-002', 'category_id' => 2, 'price' => 149000, 'stock' => 30, 'is_featured' => true, 'status' => 'active'],
            ['name' => 'Hoodie Essential', 'slug' => 'hoodie-essential', 'sku' => 'AST-003', 'category_id' => 3, 'price' => 159000, 'discount_price' => 129000, 'stock' => 25, 'is_bestseller' => true, 'is_discount' => true, 'status' => 'active'],
            ['name' => 'Sweater Rajut Premium', 'slug' => 'sweater-rajut-premium', 'sku' => 'AST-004', 'category_id' => 4, 'price' => 179000, 'stock' => 20, 'is_new' => true, 'status' => 'active'],
            ['name' => 'Jaket Bomber Classic', 'slug' => 'jaket-bomber-classic', 'sku' => 'AST-005', 'category_id' => 5, 'price' => 249000, 'discount_price' => 199000, 'stock' => 15, 'is_featured' => true, 'is_discount' => true, 'status' => 'active'],
            ['name' => 'Celana Chino Slimfit', 'slug' => 'celana-chino-slimfit', 'sku' => 'AST-006', 'category_id' => 6, 'price' => 189000, 'stock' => 40, 'is_bestseller' => true, 'status' => 'active'],
            ['name' => 'Kaos Polo Basic', 'slug' => 'kaos-polo-basic', 'sku' => 'AST-007', 'category_id' => 7, 'price' => 99000, 'stock' => 60, 'status' => 'active'],
            ['name' => 'Dress Casual Floral', 'slug' => 'dress-casual-floral', 'sku' => 'AST-008', 'category_id' => 8, 'price' => 159000, 'discount_price' => 129000, 'stock' => 20, 'is_new' => true, 'is_discount' => true, 'status' => 'active'],
        ];

        foreach ($products as $product) {
            $p = Product::create($product);
            ProductImage::create(['product_id' => $p->id, 'image_path' => 'products/placeholder.jpg', 'is_primary' => true]);
            ProductVariant::create(['product_id' => $p->id, 'color' => 'Hitam', 'size' => 'M', 'stock' => $p->stock]);
            ProductVariant::create(['product_id' => $p->id, 'color' => 'Putih', 'size' => 'L', 'stock' => $p->stock]);
        }

        $settings = [
            ['key' => 'store_name', 'value' => 'Artha Store'],
            ['key' => 'store_description', 'value' => 'Toko Fashion Online Terpercaya'],
            ['key' => 'store_email', 'value' => 'info@arthastore.com'],
            ['key' => 'store_phone', 'value' => '081234567890'],
            ['key' => 'store_address', 'value' => 'Jakarta, Indonesia'],
            ['key' => 'whatsapp_number', 'value' => '6281234567890'],
            ['key' => 'currency', 'value' => 'Rp'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
