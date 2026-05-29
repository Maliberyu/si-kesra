<?php
// app/Models/Permission.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $table = 'permissions';
    
    protected $fillable = [
        'role_id',
        'feature_id',
        'can_view',
        'can_create',
        'can_edit',
        'can_delete',
        'is_active',
    ];
    
    protected $casts = [
        'can_view' => 'boolean',
        'can_create' => 'boolean',
        'can_edit' => 'boolean',
        'can_delete' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke role
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Relasi ke feature
     */
    public function feature()
    {
        return $this->belongsTo(Feature::class);
    }
}