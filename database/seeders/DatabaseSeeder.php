<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Berita;
use App\Models\Kegiatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin RT/RW',
            'email' => 'admin@rtrw.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'nik' => '1234567890123456',
            'no_kk' => '1234567890123456',
            'alamat' => 'Jl. Contoh No. 1, RT 001/RW 001',
            'no_telepon' => '081234567890',
        ]);

        // Regular User
        User::create([
            'name' => 'Warga Test',
            'email' => 'warga@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'nik' => '6543210987654321',
            'no_kk' => '6543210987654321',
            'alamat' => 'Jl. Contoh No. 2, RT 001/RW 001',
            'no_telepon' => '081234567891',
        ]);

        // Sample Berita
        Berita::create([
            'judul' => 'Selamat Datang di Website RT/RW',
            'konten' => 'Ini adalah website resmi untuk administrasi RT/RW. Warga dapat mengajukan surat dan melihat informasi kegiatan.',
            'kategori' => 'pengumuman',
            'is_published' => true,
            'created_by' => 1,
        ]);

        // Sample Kegiatan
        Kegiatan::create([
            'nama_kegiatan' => 'Kerja Bakti Bulanan',
            'deskripsi' => 'Kegiatan kerja bakti rutin bulanan untuk membersihkan lingkungan RT/RW',
            'tanggal_mulai' => now()->addDays(7),
            'lokasi' => 'Balai RT',
            'status' => 'akan_datang',
            'created_by' => 1,
        ]);
    }
}
