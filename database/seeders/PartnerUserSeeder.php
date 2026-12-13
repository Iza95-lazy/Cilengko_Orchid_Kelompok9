<?php

namespace Database\Seeders;

use App\Models\Partner;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PartnerUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'partner@gmail.com'], // 
            [
                'name' => 'Toko Bunga Partner',
                'password' => Hash::make('password123'), // 
                'role' => 'partner', 
            ]
        );

        // Data bisnis partner, dipakai untuk auto-fill halaman checkout & profil
        Partner::updateOrCreate(
            ['email' => 'partner@gmail.com'],
            [
                'nama_partner' => 'Toko Bunga Partner',
                'no_telepon' => '081234567890',
                'alamat' => 'Jl. Anggrek No. 9, Bandung',
                'logo' => '-',
            ]
        );
    }
}