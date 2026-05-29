<?php
// app/Helpers/PermissionHelper.php
namespace App\Helpers;

use App\Models\User;

class PermissionHelper
{
    public static function can($action, $featureCode, $user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }
        
        if (!$user) {
            return false;
        }
        
        // Cek dari user permissions dulu
        $userPermission = $user->permissions()
            ->whereHas('feature', function ($query) use ($featureCode) {
                $query->where('code', $featureCode);
            })
            ->first();
        
        if ($userPermission) {
            switch ($action) {
                case 'view': return (bool) $userPermission->can_view;
                case 'create': return (bool) $userPermission->can_create;
                case 'edit': return (bool) $userPermission->can_edit;
                case 'delete': return (bool) $userPermission->can_delete;
            }
        }
        
        // Jika tidak ada, cek dari role permissions
        if ($user->role) {
            $rolePermission = $user->role->permissions()
                ->whereHas('feature', function ($query) use ($featureCode) {
                    $query->where('code', $featureCode);
                })
                ->first();
            
            if ($rolePermission) {
                switch ($action) {
                    case 'view': return (bool) $rolePermission->can_view;
                    case 'create': return (bool) $rolePermission->can_create;
                    case 'edit': return (bool) $rolePermission->can_edit;
                    case 'delete': return (bool) $rolePermission->can_delete;
                }
            }
        }
        
        return false;
    }
}