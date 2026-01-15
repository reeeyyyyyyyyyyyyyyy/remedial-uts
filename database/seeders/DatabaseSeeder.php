<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@toko.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Regular User
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@toko.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Seed 5 Barang Items
        $barangs = [
            [
                'nama_barang' => 'Laptop ASUS ROG',
                'harga' => 15000000,
                'stok' => 10,
                'deskripsi' => 'Laptop gaming ASUS ROG dengan processor Intel Core i7, RAM 16GB, SSD 512GB, dan VGA RTX 3060.',
            ],
            [
                'nama_barang' => 'Mouse Logitech G502',
                'harga' => 850000,
                'stok' => 25,
                'deskripsi' => 'Mouse gaming Logitech G502 HERO dengan sensor HERO 25K, 11 tombol programmable.',
            ],
            [
                'nama_barang' => 'Keyboard Mechanical',
                'harga' => 1200000,
                'stok' => 15,
                'deskripsi' => 'Keyboard mechanical dengan switch Cherry MX Blue, RGB backlight, anti-ghosting.',
            ],
            [
                'nama_barang' => 'Monitor LG 27 inch',
                'harga' => 3500000,
                'stok' => 8,
                'deskripsi' => 'Monitor LG 27 inch IPS, resolusi 2K QHD, refresh rate 144Hz, response time 1ms.',
            ],
            [
                'nama_barang' => 'Headset HyperX Cloud II',
                'harga' => 950000,
                'stok' => 20,
                'deskripsi' => 'Headset gaming HyperX Cloud II dengan surround sound 7.1, memory foam ear cushions.',
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::create($barang);
        }
    }
}
