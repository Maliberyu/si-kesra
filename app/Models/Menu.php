<?php
// app/Models/Menu.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'icon', 'type', 'route', 'url', 'onclick', 
        'order_num', 'parent_id', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order_num');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'menu_role')
                    ->withPivot(['can_view', 'can_create', 'can_edit', 'can_delete', 'can_export']);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_menu', 'menu_id', 'user_id')
                    ->withPivot('can_access')
                    ->withTimestamps();
    }
}