<?php
// app/Services/MenuService.php

namespace App\Services;

use App\Models\Menu;
use Illuminate\Support\Facades\Auth;

class MenuService
{
    public function getMenuForUser($user = null)
    {
        if (!$user) {
            $user = Auth::user();
        }

        if (!$user) {
            return collect();
        }

        // Untuk sementara, return menu static dulu
        // Nanti bisa diganti dengan query database
        
        return $this->getStaticMenus($user);
    }

    /**
     * Static menu untuk sementara
     */
    private function getStaticMenus($user)
    {
        $allMenus = [
            [
                'name' => 'Dashboard',
                'icon' => 'fas fa-home',
                'type' => 'link',
                'route' => 'dashboard',
                'onclick' => null,
                'roles' => ['super_admin', 'admin_desa', 'entry_data', 'pemdes', 'kader_posyandu', 'staff_bansos'],
            ],
            [
                'name' => 'Surat Menyurat',
                'icon' => 'fas fa-envelope',
                'type' => 'button',
                'onclick' => 'showMenu("suratMenu")',
                'roles' => ['super_admin', 'admin_desa', 'pemdes'],
            ],
            [
                'name' => 'Data Penduduk',
                'icon' => 'fas fa-users',
                'type' => 'button',
                'onclick' => 'showMenu("dataPenduduk")',
                'roles' => ['super_admin', 'admin_desa', 'entry_data'],
            ],
            [
                'name' => 'Statistik',
                'icon' => 'fas fa-chart-bar',
                'type' => 'button',
                'onclick' => 'showMenu("statistik")',
                'roles' => ['super_admin', 'admin_desa', 'pemdes', 'entry_data'],
            ],
            [
                'name' => 'Peta Wilayah',
                'icon' => 'fas fa-map-marker-alt',
                'type' => 'button',
                'onclick' => 'showMenu("petaWilayah")',
                'roles' => ['super_admin', 'admin_desa', 'pemdes'],
            ],
            [
                'name' => 'Koperasi & BUMDes',
                'icon' => 'fas fa-store',
                'type' => 'button',
                'onclick' => 'showMenu("koperasi")',
                'roles' => ['super_admin', 'admin_desa'],
            ],
            [
                'name' => 'Jadwal Kajian',
                'icon' => 'fas fa-book',
                'type' => 'button',
                'onclick' => 'showMenu("kajian")',
                'roles' => ['super_admin', 'admin_desa', 'pemdes'],
            ],
            [
                'name' => 'Layanan Posyandu',
                'icon' => 'fas fa-heartbeat',
                'type' => 'button',
                'onclick' => 'showMenu("posyandu")',
                'roles' => ['super_admin', 'admin_desa', 'kader_posyandu'],
            ],
            [
                'name' => 'Penerima Bantuan',
                'icon' => 'fas fa-hand-holding-heart',
                'type' => 'button',
                'onclick' => 'showMenu("bantuan")',
                'roles' => ['super_admin', 'admin_desa', 'staff_bansos'],
            ],
            [
                'name' => 'Program MBG',
                'icon' => 'fas fa-money-bill-wave',
                'type' => 'button',
                'onclick' => 'showMenu("serapanMbg")',
                'roles' => ['super_admin', 'admin_desa'],
            ],
            [
                'name' => 'User Management',
                'icon' => 'fas fa-user-cog',
                'type' => 'link',
                'route' => 'admin.users.index',
                'onclick' => null,
                'roles' => ['super_admin', 'admin_desa'],
            ],
            [
                'name' => 'Profile',
                'icon' => 'fas fa-user-edit',
                'type' => 'link',
                'route' => 'profile.edit',
                'onclick' => null,
                'roles' => ['super_admin', 'admin_desa', 'entry_data', 'pemdes', 'kader_posyandu', 'staff_bansos'],
            ],
        ];

        // Filter menu berdasarkan role user
        $filteredMenus = collect($allMenus)->filter(function ($menu) use ($user) {
            return $user->hasAnyRole($menu['roles']);
        })->values();

        // Convert to object untuk compatibility dengan view
        return $filteredMenus->map(function ($menu) {
            return (object) [
                'name' => $menu['name'],
                'icon' => $menu['icon'],
                'type' => $menu['type'],
                'url' => $menu['type'] === 'link' && isset($menu['route']) ? route($menu['route']) : '#',
                'onclick' => $menu['onclick'],
                'children' => collect(),
            ];
        });
    }

    /**
     * Get URL for menu
     */
    public function getMenuUrl($menu)
    {
        if (isset($menu['route'])) {
            return route($menu['route']);
        }
        
        return $menu['url'] ?? '#';
    }
}