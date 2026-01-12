<?php

namespace Database\Seeders;

use App\Models\User;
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
        // Seed Users
        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Regular User',
                'password' => bcrypt('password'),
                'role' => 'user',
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        // Seed Kategori Obat
        $kategori1 = \App\Models\KategoriObat::firstOrCreate(['nama_kategori' => 'Analgesik']);
        $kategori2 = \App\Models\KategoriObat::firstOrCreate(['nama_kategori' => 'Antibiotik']);

        // Seed Obat
        \App\Models\Obat::firstOrCreate(
            ['nama_obat' => 'Paracetamol'],
            [
                'kategori_id' => $kategori1->id,
                'harga' => 5000,
                'stok' => 100,
                'deskripsi' => 'Obat untuk mengurangi demam dan nyeri',
                'jenis' => 'Tablet',
            ]
        );

        \App\Models\Obat::firstOrCreate(
            ['nama_obat' => 'Amoxicillin'],
            [
                'kategori_id' => $kategori2->id,
                'harga' => 15000,
                'stok' => 50,
                'deskripsi' => 'Antibiotik untuk infeksi bakteri',
                'jenis' => 'Kapsul',
            ]
        );
    }
}
