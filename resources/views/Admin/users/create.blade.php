@extends('layouts.admin')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Pengguna Baru</h2>
@endsection

@section('content')
    <!-- Tombol Kembali -->
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" 
           class="text-blue-600 hover:text-blue-800 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar
        </a>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <!-- Nama -->
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                    Nama Lengkap *
                </label>
                <input type="text" 
                       name="name" 
                       id="name"
                       value="{{ old('name') }}"
                       class="w-full border rounded py-2 px-3 @error('name') border-red-500 @enderror"
                       required>
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                    Email *
                </label>
                <input type="email" 
                       name="email" 
                       id="email"
                       value="{{ old('email') }}"
                       class="w-full border rounded py-2 px-3 @error('email') border-red-500 @enderror"
                       required>
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                    Password *
                </label>
                <input type="password" 
                       name="password" 
                       id="password"
                       class="w-full border rounded py-2 px-3 @error('password') border-red-500 @enderror"
                       required>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="password_confirmation">
                    Konfirmasi Password *
                </label>
                <input type="password" 
                       name="password_confirmation" 
                       id="password_confirmation"
                       class="w-full border rounded py-2 px-3"
                       required>
            </div>
        </div>

        <!-- Roles -->
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Role *</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($roles as $role)
                    @if($role->name !== 'super_admin')
                        <label class="flex items-center p-2 border rounded hover:bg-gray-50 cursor-pointer">
                            <input type="radio" 
                                   name="role_id" 
                                   value="{{ $role->id }}"
                                   class="mr-2"
                                   {{ old('role_id') == $role->id ? 'checked' : ($loop->first ? 'checked' : '') }}>
                            <span class="text-gray-700">{{ $role->name }}</span>
                        </label>
                    @endif
                @endforeach
            </div>
            @error('role_id')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Hak Akses Menu -->
        <div class="mb-8 mt-8 pt-6 border-t">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">Hak Akses Menu</h3>
                <label class="flex items-center text-sm cursor-pointer">
                    <input type="checkbox" id="selectAllMenus" class="mr-2 rounded">
                    <span class="text-blue-600 hover:text-blue-800">Pilih Semua</span>
                </label>
            </div>
            
            <p class="text-sm text-gray-600 mb-4">Pilih menu yang bisa diakses:</p>
            
            @if($menus->isEmpty())
                <div class="bg-yellow-50 border border-yellow-200 rounded p-4 mb-4">
                    <p class="text-yellow-800">Tidak ada data menu. Sistem akan membuat menu default otomatis.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @php
                        $requiredMenus = ['dashboard', 'profile', 'logout'];
                        $userHasAccessMenus = old('menus', []);
                    @endphp
                    
                    @foreach($menus as $menu)
                        @if(in_array($menu->menu_key, $requiredMenus))
                            <!-- Menu Wajib -->
                            <div class="p-3 border rounded-lg bg-gray-50">
                                <div class="flex items-center">
                                    <input type="checkbox" 
                                           checked 
                                           disabled
                                           class="mr-3 h-5 w-5 rounded text-gray-400 cursor-not-allowed">
                                    <div class="flex-1">
                                        <div class="flex justify-between items-center">
                                            <span class="font-medium text-gray-800">
                                                {{ $menu->name }}
                                                <span class="text-xs text-gray-500 ml-1">(wajib)</span>
                                            </span>
                                            <span class="text-xs px-2 py-1 rounded bg-gray-200 text-gray-800">
                                                {{ $menu->type }}
                                            </span>
                                        </div>
                                        @if($menu->description)
                                            <p class="text-xs text-gray-500 mt-1">{{ $menu->description }}</p>
                                        @endif
                                    </div>
                                </div>
                                <input type="hidden" name="menus[]" value="{{ $menu->id }}">
                            </div>
                        @else
                            <!-- Menu Opsional -->
                            <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer transition-colors duration-200">
                                <input type="checkbox" 
                                       name="menus[]" 
                                       value="{{ $menu->id }}"
                                       class="mr-3 h-5 w-5 rounded text-blue-600 focus:ring-blue-500"
                                       {{ in_array($menu->id, $userHasAccessMenus) ? 'checked' : '' }}>
                                <div class="flex-1">
                                    <div class="flex justify-between items-center">
                                        <span class="font-medium text-gray-800">{{ $menu->name }}</span>
                                        <span class="text-xs px-2 py-1 rounded 
                                            @if($menu->type == 'admin') bg-red-100 text-red-800 
                                            @elseif($menu->type == 'user') bg-blue-100 text-blue-800 
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ $menu->type }}
                                        </span>
                                    </div>
                                    @if($menu->description)
                                        <p class="text-xs text-gray-500 mt-1">{{ $menu->description }}</p>
                                    @endif
                                </div>
                            </label>
                        @endif
                    @endforeach
                </div>
            @endif
            
            @error('menus')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Status -->
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
            <div class="flex space-x-6">
                <label class="flex items-center cursor-pointer">
                    <input type="radio" name="is_active" value="1" checked class="mr-2">
                    <span class="text-green-600 font-medium">Aktif</span>
                </label>
                <label class="flex items-center cursor-pointer">
                    <input type="radio" name="is_active" value="0" class="mr-2">
                    <span class="text-red-600 font-medium">Nonaktif</span>
                </label>
            </div>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end space-x-3 pt-4 border-t">
            <a href="{{ route('admin.users.index') }}" 
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-6 rounded transition duration-200">
                Batal
            </a>
            <button type="submit" 
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded transition duration-200">
                Simpan Pengguna
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('selectAllMenus');
        const menuCheckboxes = document.querySelectorAll('input[name="menus[]"]:not([disabled])');
        
        if (selectAllCheckbox) {
            // Select all functionality
            selectAllCheckbox.addEventListener('change', function(e) {
                menuCheckboxes.forEach(checkbox => {
                    checkbox.checked = e.target.checked;
                });
            });
            
            // Auto-check select all if all optional menus are checked
            menuCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const allChecked = Array.from(menuCheckboxes).every(cb => cb.checked);
                    selectAllCheckbox.checked = allChecked;
                });
            });
            
            // Initial check for select all
            const initialAllChecked = Array.from(menuCheckboxes).every(cb => cb.checked);
            selectAllCheckbox.checked = initialAllChecked;
        }
    });
</script>
@endpush