<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama sebelum menambahkan yang baru jika memungkinkan (atau gunakan migrate:fresh)
        // DB::table('categories')->truncate(); 
        
        DB::table('categories')->insert([
            // Kategori utama untuk aplikasi Self-Service Pizza
            ['category' => 'Pizza', 'created_at' => now(), 'updated_at' => now()],
            ['category' => 'Minuman', 'created_at' => now(), 'updated_at' => now()],
            ['category' => 'Sidedish', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}