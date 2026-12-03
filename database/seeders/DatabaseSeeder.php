<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Buku\Models\Buku;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Petugas Perpustakaan (Admin)',
            'email' => 'admin@sipustaka.ac.id',
            'password' => 'password',
        ]);

        User::factory()->create([
            'name' => 'Cherrisha Navadine Olian',
            'email' => 'user@sipustaka.ac.id',
            'password' => 'password',
        ]);

        Buku::insert([
            [
                'judul' => 'Arsitektur Perangkat Lunak Modern & HMVC',
                'penulis' => 'Dr. Ir. Budi Raharjo, M.Sc.',
                'penerbit' => 'Informatika Bandung',
                'tahun_terbit' => 2025,
                'stok' => 12,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Rekayasa Web Enterprise dengan Laravel 12',
                'penulis' => 'Rinaldi Munir, M.T.',
                'penerbit' => 'Penerbit ITB',
                'tahun_terbit' => 2026,
                'stok' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Sistem Basis Data Terdistribusi',
                'penulis' => 'Abdul Kadir',
                'penerbit' => 'Andi Offset',
                'tahun_terbit' => 2024,
                'stok' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
