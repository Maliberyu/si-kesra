<?php
// app/Http\Controllers/Admin/RolePermissionController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Menu;
use Illuminate\Http\Request;

class RolePermissionController extends Controller
{
    /**
     * Show form untuk atur permission per role
     */
    public function edit($roleId)
    {
        $role = Role::with(['menus' => function($query) {
            $query->where('is_active', true)
                  ->orderBy('order_num');
        }])->findOrFail($roleId);
        
        $allMenus = Menu::where('is_active', true)
                        ->orderBy('order_num')
                        ->get();
        
        return view('admin.roles.permissions', compact('role', 'allMenus'));
    }
    
    /**
     * Update permissions untuk role
     */
    public function update(Request $request, $roleId)
    {
        $role = Role::findOrFail($roleId);
        
        $permissions = $request->input('permissions', []);
        
        $syncData = [];
        foreach ($permissions as $menuId => $actions) {
            $syncData[$menuId] = [
                'can_view' => isset($actions['view']) && $actions['view'] === '1',
                'can_create' => isset($actions['create']) && $actions['create'] === '1',
                'can_edit' => isset($actions['edit']) && $actions['edit'] === '1',
                'can_delete' => isset($actions['delete']) && $actions['delete'] === '1',
                'can_export' => isset($actions['export']) && $actions['export'] === '1',
            ];
        }
        
        $role->menus()->sync($syncData);
        
        return redirect()->route('admin.roles.index')
            ->with('success', 'Hak akses untuk role ' . $role->name . ' berhasil diupdate!');
    }
    
    /**
     * Reset semua permissions untuk role
     */
    public function reset($roleId)
    {
        $role = Role::findOrFail($roleId);
        
        // Reset semua ke default (hanya view)
        $syncData = [];
        $menus = Menu::where('is_active', true)->get();
        
        foreach ($menus as $menu) {
            $syncData[$menu->id] = [
                'can_view' => true,
                'can_create' => false,
                'can_edit' => false,
                'can_delete' => false,
                'can_export' => false,
            ];
        }
        
        $role->menus()->sync($syncData);
        
        return back()->with('success', 'Semua hak akses berhasil direset ke default!');
    }
}