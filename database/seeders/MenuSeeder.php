<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run()
    {
        // HAPUS SEMUA MENU LAMA
        Menu::query()->delete();
        
        $menus = [
            [
                'id' => 1,
                'name' => 'Dashboard',
                'icon' => 'fas fa-home',
                'type' => 'link',
                'route' => 'dashboard',
                'order_num' => 1,
            ],
            [
                'id' => 2,
                'name' => 'Surat Menyurat',
                'icon' => 'fas fa-envelope',
                'type' => 'button',
                'onclick' => 'showMenu("suratMenu")',
                'order_num' => 2,
            ],
            [
                'id' => 3,
                'name' => 'Data Penduduk',
                'icon' => 'fas fa-users',
                'type' => 'button',
                'onclick' => 'showMenu("dataPenduduk")',
                'order_num' => 3,
            ],
            [
                'id' => 4,
                'name' => 'Statistik',
                'icon' => 'fas fa-chart-bar',
                'type' => 'button',
                'onclick' => 'showMenu("statistik")',
                'order_num' => 4,
            ],
            [
                'id' => 5,
                'name' => 'Peta Wilayah',
                'icon' => 'fas fa-map-marker-alt',
                'type' => 'button',
                'onclick' => 'showMenu("petaWilayah")',
                'order_num' => 5,
            ],
            [
                'id' => 6,
                'name' => 'Koperasi & BUMDes',
                'icon' => 'fas fa-store',
                'type' => 'button',
                'onclick' => 'showMenu("koperasi")',
                'order_num' => 6,
            ],
            [
                'id' => 7,
                'name' => 'Jadwal Kajian',
                'icon' => 'fas fa-book',
                'type' => 'button',
                'onclick' => 'showMenu("kajian")',
                'order_num' => 7,
            ],
            [
                'id' => 8,
                'name' => 'Layanan Posyandu',
                'icon' => 'fas fa-heartbeat',
                'type' => 'button',
                'onclick' => 'showMenu("posyandu")',
                'order_num' => 8,
            ],
            [
                'id' => 9,
                'name' => 'Penerima Bantuan',
                'icon' => 'fas fa-hand-holding-heart',
                'type' => 'button',
                'onclick' => 'showMenu("bantuan")',
                'order_num' => 9,
            ],
            [
                'id' => 10,
                'name' => 'Program MBG',
                'icon' => 'fas fa-money-bill-wave',
                'type' => 'button',
                'onclick' => 'showMenu("serapanMbg")',
                'order_num' => 10,
            ],
            [
                'id' => 11,
                'name' => 'User Management',
                'icon' => 'fas fa-user-cog',
                'type' => 'link',
                'route' => 'admin.users.index',
                'order_num' => 11,
            ],
            [
                'id' => 12,
                'name' => 'Profile',
                'icon' => 'fas fa-user-edit',
                'type' => 'link',
                'route' => 'profile.edit',
                'order_num' => 90,
            ],
            [
                'id' => 13,
                'name' => 'Logout',
                'icon' => 'fas fa-sign-out-alt',
                'type' => 'link',
                'route' => 'logout',
                'order_num' => 100,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }

        $this->command->info('✅ Menu berhasil dibuat: ' . Menu::count() . ' menu');
    }
}