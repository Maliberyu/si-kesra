<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',          // HANYA role_id saja
        'is_active',
        'dusun_access',
        'nip',
        'pangkat_golongan',
        'jabatan_id',
        'unit_kerja_id',
        // HAPUS 'role' dari sini!
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // ====================
    // RELATIONSHIPS - SIMPLIFIED!
    // ====================
    
    /**
     * Role relationship
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    
    /**
     * Menu access via role (pakai menu_role table)
     */
    public function menus()
    {
        return $this->hasManyThrough(
            Menu::class,
            MenuRole::class,
            'role_id',      // Foreign key on menu_role table
            'id',           // Foreign key on menus table
            'role_id',      // Local key on users table
            'menu_id'       // Local key on menu_role table
        );
    }
    
    /**
     * Direct menu access per user (jika ada user_menu table)
     */
    public function directMenus()
    {
        return $this->belongsToMany(Menu::class, 'user_menu', 'user_id', 'menu_id')
                    ->withPivot('can_access')
                    ->withTimestamps();
    }
    
    /**
     * Jabatan relationship
     */
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }
    
    /**
     * Unit kerja relationship
     */
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }
    
    // ====================
    // HELPER METHODS - SIMPLE VERSION!
    // ====================
    
    /**
     * Check if user has specific role
     */
    public function hasRole($roleCode): bool
    {
        // Load role jika belum
        if (!$this->relationLoaded('role')) {
            $this->load('role');
        }
        
        return $this->role && $this->role->code === $roleCode;
    }
    
    /**
     * Check if user is super admin
     */
    public function isSuperAdmin(): bool
    {
        if (!$this->relationLoaded('role')) {
            $this->load('role');
        }
        
        return $this->role && $this->role->is_super_admin == 1;
    }
    
    /**
     * Check if user has any of the given roles
     */
    public function hasAnyRole(array $roleCodes): bool
    {
        if (!$this->relationLoaded('role')) {
            $this->load('role');
        }
        
        if (!$this->role) {
            return false;
        }
        
        return in_array($this->role->code, $roleCodes);
    }
    
    /**
     * Get user's role name for display
     */
    public function getRoleName(): string
    {
        if (!$this->relationLoaded('role')) {
            $this->load('role');
        }
        
        return $this->role ? $this->role->name : 'Tidak ada role';
    }
    
    /**
     * Get role display name
     */
    public function getRoleDisplayName(): string
    {
        return $this->getRoleName();
    }
    
    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->is_active == 1;
    }
    
    /**
     * Activate user
     */
    public function activate(): void
    {
        $this->update(['is_active' => true]);
    }
    
    /**
     * Deactivate user
     */
    public function deactivate(): void
    {
        $this->update(['is_active' => false]);
    }
    
    // ====================
    // SCOPES
    // ====================
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeByRole($query, $roleCode)
    {
        return $query->whereHas('role', function($q) use ($roleCode) {
            $q->where('code', $roleCode);
        });
    }
    
    public function scopeByDusun($query, $dusun)
    {
        return $query->where('dusun_access', $dusun);
    }
    
    public function scopeWithRole($query)
    {
        return $query->with('role');
    }
    
    // ====================
    // MENU ACCESS METHODS
    // ====================
    
    /**
     * Check if user can access menu via role
     */
    public function canAccessMenu($menuKey, $action = 'view'): bool
    {
        if (!$this->role_id) {
            return false;
        }
        
        // Cari menu berdasarkan menu_key
        $menu = Menu::where('menu_key', $menuKey)->first();
        
        if (!$menu) {
            return false;
        }
        
        // Cek apakah role punya akses ke menu ini
        $menuRole = MenuRole::where('role_id', $this->role_id)
                           ->where('menu_id', $menu->id)
                           ->first();
        
        if (!$menuRole) {
            return false;
        }
        
        switch ($action) {
            case 'view': return $menuRole->can_view == 1;
            case 'create': return $menuRole->can_create == 1;
            case 'edit': return $menuRole->can_edit == 1;
            case 'delete': return $menuRole->can_delete == 1;
            case 'export': return $menuRole->can_export == 1;
            default: return $menuRole->can_view == 1;
        }
    }
    
    /**
     * Check if user has direct menu access (via user_menu)
     */
    public function hasDirectMenuAccess($menuId): bool
    {
        return $this->directMenus()->where('menu_id', $menuId)->exists();
    }
}