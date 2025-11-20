<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'name' => 'Laptop ASUS',
            'description' => 'Laptop untuk kebutuhan kerja',
            'status' => 'tersedia'
        ]);

        Item::create([
            'name' => 'Proyektor Epson',
            'description' => 'Digunakan untuk presentasi',
            'status' => 'tersedia'
        ]);

        Item::create([
            'name' => 'Kamera Canon',
            'description' => 'Untuk dokumentasi kegiatan',
            'status' => 'tersedia'
        ]);
    }
}
