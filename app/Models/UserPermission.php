<?php
// app/Models/UserPermission.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPermission extends Model
{
    use HasFactory;
    
    protected $table = 'user_permissions';
    
    protected $fillable = [
        'user_id',
        'feature_id',
        'can_view',
        'can_create',
        'can_edit',
        'can_delete',
        'is_active',
    ];
    
    /**
     * Relasi ke feature
     */
    public function feature()
    {
        return $this->belongsTo(Feature::class);
    }
    
    /**
     * Relasi ke user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}