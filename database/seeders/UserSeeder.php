<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Lab;
use App\Models\RequestKebutuhan;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bersihkan data lama biar ga double
        User::truncate();
        Lab::truncate();
        RequestKebutuhan::truncate();

        // 2. Akun SPV untuk login (thifal123 / password123)
        User::create([
            'nama' => 'Ali rajin mengaji',
            'nim' => '2511234567',
            'username' => 'thifal123',
            'password' => Hash::make('password123'),
            'role' => 'SPV',
            'status_aktif' => true,
        ]);

        // 3. Tambah 114 User Aktif dummy biar totalnya 115 kayak di Figma lu bro!
        for ($i = 1; $i <= 114; $i++) {
            User::create([
                'nama' => 'User Dummy ' . $i,
                'nim' => str_pad((string) (2511000000 + $i), 10, '0', STR_PAD_LEFT),
                'username' => 'user' . $i,
                'password' => Hash::make('password123'),
                'role' => 'Assistant',
                'status_aktif' => true,
            ]);
        }

        // 4. Tambah 11 Laboratorium dummy sesuai angka Figma
        for ($i = 1; $i <= 11; $i++) {
            Lab::create([
                'nama_lab' => 'Lab ' . $i,
                'lokasi' => 'Gedung ICT Lt. ' . $i,
            ]);
        }

        // 5. Tambah 8 Request Kebutuhan status Pending sesuai angka Figma
        for ($i = 1; $i <= 8; $i++) {
            RequestKebutuhan::create([
                'user_id' => 1,
                'nama_barang' => 'Barang ' . $i,
                'jumlah' => 5,
                'status' => 'Pending',
            ]);
        }
    }
}
