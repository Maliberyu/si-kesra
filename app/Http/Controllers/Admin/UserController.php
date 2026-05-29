<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check()) {
                abort(403, 'Silakan login terlebih dahulu');
            }
            
            $user = auth()->user();
            if (!$user->hasAnyRole(['super_admin', 'admin_desa'])) {
                abort(403, 'Unauthorized access');
            }
            
            return $next($request);
        });
    }

    /**
     * Display a listing of users
     */
    public function index()
    {
        $users = User::with('role')->orderBy('name')->paginate(15);
        $roles = Role::orderBy('name')->get();
        
        return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Show form for creating new user
     */
    public function create()
    {
        $roles = Role::where('is_super_admin', false)->get();
        $menus = Menu::orderBy('order_num')->get();
        
        return view('admin.users.create', compact('roles', 'menus'));
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        try {
            // 1. Validasi sederhana
            $request->validate([
                'name' => 'required|string|max:100',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6|confirmed',
                'role_id' => 'required|exists:roles,id',
                'menus' => 'nullable|array',
                'menus.*' => 'exists:menus,id',
            ]);
            
            // 2. Buat user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $request->role_id,
                'is_active' => $request->has('is_active') ? 1 : 0,
            ]);
            
            // 3. Simpan menu access ke menu_role
            if ($request->has('menus')) {
                foreach ($request->menus as $menuId) {
                    DB::table('menu_role')->updateOrInsert(
                        [
                            'menu_id' => $menuId,
                            'role_id' => $user->role_id,
                        ],
                        [
                            'can_view' => 1,
                            'can_create' => 1,
                            'can_edit' => 1,
                            'can_delete' => 0,
                            'can_export' => 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }
            }
            
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User berhasil ditambahkan!');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified user - PASTIKAN ADA!
     */
    public function show($id)
    {
        $user = User::with(['role', 'menus'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show form for editing user - PASTIKAN ADA!
     */
    public function edit($id)
    {
        $user = User::with(['role', 'menus'])->findOrFail($id);
        $roles = Role::all();
        $menus = Menu::orderBy('order_num')->get();
        
        // Get menu access untuk role user ini
        $userMenuAccess = DB::table('menu_role')
            ->where('role_id', $user->role_id)
            ->pluck('menu_id')
            ->toArray();
        
        return view('admin.users.edit', compact('user', 'roles', 'menus', 'userMenuAccess'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        try {
            $request->validate([
                'name' => 'required|string|max:100',
                'email' => [
                    'required',
                    'email',
                    Rule::unique('users')->ignore($user->id),
                ],
                'password' => 'nullable|min:6|confirmed',
                'role_id' => 'required|exists:roles,id',
                'menus' => 'nullable|array',
                'menus.*' => 'exists:menus,id',
            ]);

            // Update user data
            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'role_id' => $request->role_id,
                'is_active' => $request->has('is_active') ? 1 : 0,
            ];

            // Update password jika diisi
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            // Hapus semua menu access untuk role ini
            DB::table('menu_role')->where('role_id', $request->role_id)->delete();
            
            // Simpan menu access baru
            if ($request->has('menus')) {
                foreach ($request->menus as $menuId) {
                    DB::table('menu_role')->insert([
                        'menu_id' => $menuId,
                        'role_id' => $request->role_id,
                        'can_view' => 1,
                        'can_create' => 1,
                        'can_edit' => 1,
                        'can_delete' => 0,
                        'can_export' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User berhasil diupdate!');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified user
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Cegah menghapus diri sendiri
            if ($user->id === auth()->id()) {
                return redirect()
                    ->route('admin.users.index')
                    ->with('error', 'Tidak bisa menghapus akun sendiri!');
            }

            // Hapus menu access untuk role user ini
            DB::table('menu_role')->where('role_id', $user->role_id)->delete();
            
            // Hapus user
            $user->delete();
            
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User berhasil dihapus!');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}