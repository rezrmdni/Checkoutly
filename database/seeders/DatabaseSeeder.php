<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@checkoutly.test'],
            [
                'name' => 'Admin Checkoutly',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@checkoutly.test'],
            [
                'name' => 'Kasir Satu',
                'password' => Hash::make('password'),
                'role' => 'kasir',
            ]
        );

        $minuman = Category::updateOrCreate(
            ['slug' => 'minuman'],
            ['name' => 'Minuman']
        );

        $makanan = Category::updateOrCreate(
            ['slug' => 'makanan'],
            ['name' => 'Makanan']
        );

        Product::updateOrCreate(
            ['sku' => 'MNM-001'],
            [
                'category_id' => $minuman->id,
                'name' => 'Kopi Susu Gula Aren',
                'purchase_price' => 10000,
                'selling_price' => 18000,
                'stock' => 50,
            ]
        );

        Product::updateOrCreate(
            ['sku' => 'MKN-001'],
            [
                'category_id' => $makanan->id,
                'name' => 'Croissant Butter',
                'purchase_price' => 12000,
                'selling_price' => 22000,
                'stock' => 30,
            ]
        );
    }
}