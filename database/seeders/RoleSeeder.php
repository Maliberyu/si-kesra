<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['name' => 'Super Admin',          'code' => 'super_admin'],
            ['name' => 'Admin Desa',            'code' => 'admin_desa'],
            ['name' => 'Entry Data',            'code' => 'entry_data'],
            ['name' => 'Pemdes',                'code' => 'pemdes'],
            ['name' => 'Kader Posyandu',        'code' => 'kader_posyandu'],
            ['name' => 'Staff Bansos',          'code' => 'staff_bansos'],
            // Role baru
            ['name' => 'Petugas Sensus',        'code' => 'petugas_sensus'],
            ['name' => 'Petugas Koperasi/BUMDes','code' => 'petugas_koperasi'],
            ['name' => 'Petugas Keagamaan',     'code' => 'petugas_keagamaan'],
            ['name' => 'Guru/Petugas Sekolah',  'code' => 'guru_sekolah'],
            ['name' => 'Bidan Desa',            'code' => 'bidan_desa'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['code' => $role['code']],
                ['name' => $role['name']]
            );
        }

        $this->command->info('Semua role berhasil ditambahkan!');
        $this->command->info('Daftar role: ' . Role::pluck('name')->implode(', '));
    }
}
