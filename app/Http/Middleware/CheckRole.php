<?php
// app/Http/Middleware/CheckRole.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        // Jika tidak ada roles yang ditentukan, allow access
        if (empty($roles)) {
            return $next($request);
        }
        
        // Super admin bisa akses semua
        if ($user->isSuperAdmin()) {
            return $next($request);
        }
        
        // Check jika user memiliki salah satu role yang diizinkan
        if (!$user->hasAnyRole($roles)) {
            return redirect()->route('dashboard')
                ->with('error', 'Anda tidak memiliki akses ke halaman ini!');
        }
        
        return $next($request);
    }
}