<?php
// app/Models/Feature.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasFactory;

    protected $table = 'features';
    
    protected $fillable = [
        'name',
        'code',
        'icon',
        'group',
        'order',
        'is_active',
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke permissions (role permissions)
     */
    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }

    /**
     * Relasi ke user_permissions (custom user permissions)
     */
    public function userPermissions()
    {
        return $this->hasMany(UserPermission::class);
    }

    /**
     * Scope untuk feature aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk feature dengan group tertentu
     */
    public function scopeGroup($query, $group)
    {
        return $query->where('group', $group);
    }
}