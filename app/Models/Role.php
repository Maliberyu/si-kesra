<?php
// app/Models/Role.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'is_super_admin',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_super_admin' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ====================
    // RELATIONSHIPS
    // ====================
    
    /**
     * Users relationship
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
    
    // ====================
    // HELPER METHODS
    // ====================
    
    /**
     * Check if role is super admin
     */
    public function isSuperAdmin()
    {
        return $this->is_super_admin == 1;
    }
    
    /**
     * Get all users count
     */
    public function getUsersCount()
    {
        return $this->users()->count();
    }
    
    /**
     * Get active users count
     */
    public function getActiveUsersCount()
    {
        return $this->users()->where('is_active', true)->count();
    }
    
    /**
     * Scope for super admin roles
     */
    public function scopeSuperAdmin($query)
    {
        return $query->where('is_super_admin', true);
    }
    
    /**
     * Scope for non-super admin roles
     */
    public function scopeRegular($query)
    {
        return $query->where('is_super_admin', false);
    }
    
    /**
     * Get role by code
     */
    public static function findByCode($code)
    {
        return self::where('code', $code)->first();
    }
    
    /**
     * Check if role exists by code
     */
    public static function existsByCode($code)
    {
        return self::where('code', $code)->exists();
    }
    public function menus()
{
    return $this->belongsToMany(Menu::class, 'menu_role')
                ->using(MenuRole::class)
                ->withPivot(['can_view', 'can_create', 'can_edit', 'can_delete', 'can_export'])
                ->withTimestamps();
}
}
