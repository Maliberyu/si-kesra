<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuRole extends Model
{
    protected $table = 'menu_role';
    
    protected $fillable = [
        'menu_id', 'role_id', 'can_view', 'can_create', 
        'can_edit', 'can_delete', 'can_export'
    ];
    
    public $timestamps = true;
    
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
    
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}