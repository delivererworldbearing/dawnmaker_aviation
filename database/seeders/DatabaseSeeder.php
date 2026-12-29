<?php

namespace Database\Seeders;

use App\Models\DataPilot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Admin Dawnmaker',
            'email' => 'admin@dawnmaker.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Akun Pilot (Phainon)
        $akunPilot = User::create([
            'name' => 'Phainon Khaslana',
            'email' => 'phainon@dawnmaker.com',
            'password' => Hash::make('pilot123'),
            'role' => 'pilot',
        ]);

        // Data Pilot Awal
        DataPilot::create([
            'user_id' => $akunPilot->id,
            'nomor_lisensi' => 'ATPL-001',
            'nama' => 'Phainon Khaslana',
            'pangkat' => 'Captain',
            'jenis_lisensi' => 'ATPL',
            'jam_terbang' => 4200,
            'no_hp' => '081234560001',
            'status' => true,
        ]);

        DataPilot::create([
            'nomor_lisensi' => 'CPL-002',
            'nama' => 'Aglaea Aurelia',
            'pangkat' => 'Captain',
            'jenis_lisensi' => 'ATPL',
            'jam_terbang' => 3650,
            'no_hp' => '081234560002',
            'status' => true,
        ]);

        DataPilot::create([
            'nomor_lisensi' => 'CPL-003',
            'nama' => 'Mydei Kratos',
            'pangkat' => 'First Officer',
            'jenis_lisensi' => 'CPL',
            'jam_terbang' => 1850,
            'no_hp' => '081234560003',
            'status' => true,
        ]);

        DataPilot::create([
            'nomor_lisensi' => 'CPL-004',
            'nama' => 'Castorice Elysia',
            'pangkat' => 'First Officer',
            'jenis_lisensi' => 'CPL',
            'jam_terbang' => 1240,
            'no_hp' => '081234560004',
            'status' => false,
        ]);

        DataPilot::create([
            'nomor_lisensi' => 'PPL-005',
            'nama' => 'Raka Pratama',
            'pangkat' => 'Cadet',
            'jenis_lisensi' => 'PPL',
            'jam_terbang' => 320,
            'no_hp' => '081234560005',
            'status' => false,
        ]);
    }
}
