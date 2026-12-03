<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Petugas
        User::firstOrCreate(
            ['email' => 'admin@perpustakaan.com'],
            [
                'name' => 'Petugas Perpustakaan',
                'password' => Hash::make('password123'),
            ]
        );

        // Data Buku
        $bukuList = [
            ['tittle' => 'Pemrograman Web dengan PHP', 'author' => 'Budi Raharjo', 'kategori' => 'Teknologi', 'stok' => 5],
            ['tittle' => 'Basis Data Dasar', 'author' => 'Abdul Kadir', 'kategori' => 'Teknologi', 'stok' => 3],
            ['tittle' => 'Algoritma dan Struktur Data', 'author' => 'Rinaldi Munir', 'kategori' => 'Ilmu Komputer', 'stok' => 4],
            ['tittle' => 'Jaringan Komputer', 'author' => 'Andrew Tanenbaum', 'kategori' => 'Teknologi', 'stok' => 2],
            ['tittle' => 'Kecerdasan Buatan', 'author' => 'Sri Kusumadewi', 'kategori' => 'Ilmu Komputer', 'stok' => 6],
        ];

        foreach ($bukuList as $buku) {
            Buku::firstOrCreate(
                ['tittle' => $buku['tittle']],
                $buku
            );
        }

        // Data Anggota
        $anggotaList = [
            ['nama' => 'Ahmad Fauzi', 'email' => 'ahmad@mail.com', 'no_tlp' => '081234567890'],
            ['nama' => 'Siti Nurhaliza', 'email' => 'siti@mail.com', 'no_tlp' => '082345678901'],
            ['nama' => 'Rizky Pratama', 'email' => 'rizky@mail.com', 'no_tlp' => '083456789012'],
        ];

        foreach ($anggotaList as $anggota) {
            Anggota::firstOrCreate(
                ['email' => $anggota['email']],
                $anggota
            );
        }
    }
}
