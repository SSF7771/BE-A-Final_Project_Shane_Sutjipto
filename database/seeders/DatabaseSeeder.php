<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

         User::create([
            'name' => 'Pak Noa Admin',
            'admin_id' => 'ADMIN-LONDO-01',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'phone' => '0812345678',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Budi Setiawan',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'phone' => '0887654321',
            'role' => 'user',
        ]);

        $category = Category::create(['name' => 'Makanan']);

        Item::create([
            'category_id' => $category->id,
            'name' => 'Bakmi Special Gajah Mada',
            'price' => 25000,
            'quantity' => 12,
            'image' => 'bakmi.jpg',
        ]);

        Item::create([
            'category_id' => $category->id,
            'name' => 'Es Teh Manis',
            'price' => 5000,
            'quantity' => 0,
            'image' => 'esteh.jpg',
        ]);
    }
}
