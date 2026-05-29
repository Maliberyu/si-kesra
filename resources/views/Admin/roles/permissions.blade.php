{{-- resources/views/admin/roles/permissions.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-user-shield mr-2"></i>Atur Hak Akses Menu: {{ $role->name }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('admin.roles.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <button onclick="checkAll('view')" 
                        class="inline-flex items-center px-3 py-2 bg-blue-500 text-white rounded-md text-sm">
                    <i class="fas fa-check-square mr-1"></i>Centang Semua View
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Info Role -->
            <div class="mb-6 p-4 bg-blue-50 border-l-4 border-blue-500">
                <h4 class="font-bold text-blue-800">
                    <i class="fas fa-info-circle mr-2"></i>Role: {{ $role->name }}
                </h4>
                <p class="text-blue-700 text-sm mt-1">{{ $role->description }}</p>
                <p class="text-blue-600 text-xs mt-2">
                    <i class="fas fa-users mr-1"></i>
                    {{ $role->users_count ?? 0 }} user memiliki role ini
                </p>
            </div>
            
            <!-- Permission Form -->
            <form action="{{ route('admin.roles.permissions.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <!-- Menu Groups -->
                        @php
                            $menuGroups = [
                                'dashboard' => 'Dashboard',
                                'surat' => 'Surat Menyurat',
                                'data' => 'Data Master',
                                'laporan' => 'Laporan & Statistik',
                                'wilayah' => 'Wilayah & Peta',
                                'kesehatan' => 'Kesehatan',
                                'bantuan' => 'Bantuan Sosial',
                                'keuangan' => 'Keuangan',
                                'system' => 'Sistem',
                            ];
                        @endphp
                        
                        @foreach($menuGroups as $groupKey => $groupName)
                            @php
                                $groupMenus = $allMenus->filter(function($menu) use ($groupKey) {
                                    // Simple grouping logic, bisa disesuaikan
                                    return str_contains(strtolower($menu->name), $groupKey) || 
                                           $groupKey === 'dashboard' && $menu->route === 'dashboard';
                                });
                            @endphp
                            
                            @if($groupMenus->isNotEmpty())
                            <div class="mb-8">
                                <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">
                                    <i class="fas fa-folder mr-2"></i>{{ $groupName }}
                                </h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($groupMenus as $menu)
                                    @php
                                        $roleMenu = $role->menus->where('id', $menu->id)->first();
                                        $pivot = $roleMenu ? $roleMenu->pivot : null;
                                    @endphp
                                    <div class="border rounded-lg p-4 hover:shadow-md transition">
                                        <!-- Menu Header -->
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="flex items-center">
                                                <i class="{{ $menu->icon }} text-orange-500 mr-2"></i>
                                                <span class="font-medium">{{ $menu->name }}</span>
                                            </div>
                                            <div class="flex items-center">
                                                <label class="flex items-center cursor-pointer">
                                                    <div class="relative">
                                                        <input type="checkbox" 
                                                               name="permissions[{{ $menu->id }}][view]"
                                                               value="1"
                                                               class="sr-only permission-toggle"
                                                               {{ $pivot && $pivot->can_view ? 'checked' : '' }}
                                                               data-menu="{{ $menu->id }}">
                                                        <div class="block bg-gray-300 w-10 h-6 rounded-full toggle-bg"></div>
                                                        <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition toggle-dot"></div>
                                                    </div>
                                                    <span class="ml-2 text-sm text-gray-600">Aktif</span>
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <!-- Permission Actions -->
                                        @if($pivot && $pivot->can_view)
                                        <div class="space-y-2 pl-6 border-l-2 border-orange-200">
                                            @if(in_array($menu->type, ['link', 'dropdown']))
                                            <!-- CREATE Permission -->
                                            <label class="flex items-center">
                                                <input type="checkbox" 
                                                       name="permissions[{{ $menu->id }}][create]"
                                                       value="1"
                                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500"
                                                       {{ $pivot && $pivot->can_create ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-gray-700">Tambah Data</span>
                                            </label>
                                            
                                            <!-- EDIT Permission -->
                                            <label class="flex items-center">
                                                <input type="checkbox" 
                                                       name="permissions[{{ $menu->id }}][edit]"
                                                       value="1"
                                                       class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500"
                                                       {{ $pivot && $pivot->can_edit ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-gray-700">Edit Data</span>
                                            </label>
                                            
                                            <!-- DELETE Permission -->
                                            <label class="flex items-center">
                                                <input type="checkbox" 
                                                       name="permissions[{{ $menu->id }}][delete]"
                                                       value="1"
                                                       class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500"
                                                       {{ $pivot && $pivot->can_delete ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-gray-700">Hapus Data</span>
                                            </label>
                                            @endif
                                            
                                            <!-- EXPORT Permission -->
                                            <label class="flex items-center">
                                                <input type="checkbox" 
                                                       name="permissions[{{ $menu->id }}][export]"
                                                       value="1"
                                                       class="rounded border-gray-300 text-purple-600 shadow-sm focus:ring-purple-500"
                                                       {{ $pivot && $pivot->can_export ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-gray-700">Export Data</span>
                                            </label>
                                        </div>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        @endforeach
                        
                        <!-- Action Buttons -->
                        <div class="mt-8 pt-6 border-t flex justify-between">
                            <div>
                                <button type="button" onclick="resetForm()" 
                                        class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 transition">
                                    <i class="fas fa-undo mr-2"></i>Reset
                                </button>
                                
                                <a href="{{ route('admin.roles.permissions.reset', $role->id) }}" 
                                   onclick="return confirm('Reset semua hak akses ke default?')"
                                   class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 ml-2 transition">
                                    <i class="fas fa-history mr-2"></i>Reset ke Default
                                </a>
                            </div>
                            
                            <div>
                                <a href="{{ route('admin.roles.index') }}" 
                                   class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 mr-2 transition">
                                    <i class="fas fa-times mr-2"></i>Batal
                                </a>
                                
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 bg-orange-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-orange-600 focus:bg-orange-600 active:bg-orange-700 transition">
                                    <i class="fas fa-save mr-2"></i>Simpan Hak Akses
                                </button>
                            </div>
                            {{-- resources/views/admin/roles/permissions.blade.php --}}
<!-- Tambah breadcrumb atau info user -->
<div class="mb-4">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:text-blue-700">
                    <i class="fas fa-users mr-1"></i>User Management
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400"></i>
                    <span class="ml-1 text-gray-500">Atur Hak Akses</span>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400"></i>
                    <span class="ml-1 font-medium">{{ $role->name }}</span>
                </div>
            </li>
        </ol>
    </nav>
    
    <!-- Info tambahan -->
    @if(session('info'))
    <div class="mt-2 p-3 bg-blue-50 text-blue-700 rounded-lg">
        {{ session('info') }}
    </div>
    @endif
</div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

@push('styles')
<style>
.permission-toggle:checked ~ .toggle-bg {
    background-color: #10b981; /* green-500 */
}
.permission-toggle:checked ~ .toggle-dot {
    transform: translateX(100%);
    background-color: #ffffff;
}
.toggle-bg {
    transition: background-color 0.2s;
}
.toggle-dot {
    transition: transform 0.2s;
}
</style>
@endpush

@push('scripts')
<script>
function checkAll(action = 'view') {
    document.querySelectorAll(`input[name$="[${action}]"]`).forEach(checkbox => {
        checkbox.checked = true;
    });
}

function resetForm() {
    if (confirm('Reset semua perubahan?')) {
        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            checkbox.checked = false;
        });
    }
}

// Toggle child permissions when parent (view) is unchecked
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.permission-toggle').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const menuId = this.dataset.menu;
            const childPermissions = document.querySelectorAll(`input[name="permissions[${menuId}][create]"],
                                                                input[name="permissions[${menuId}][edit]"],
                                                                input[name="permissions[${menuId}][delete]"],
                                                                input[name="permissions[${menuId}][export]"]`);
            
            if (!this.checked) {
                childPermissions.forEach(checkbox => {
                    checkbox.checked = false;
                    checkbox.disabled = true;
                });
            } else {
                childPermissions.forEach(checkbox => {
                    checkbox.disabled = false;
                });
            }
        });
        
        // Trigger initial state
        toggle.dispatchEvent(new Event('change'));
    });
});
</script>
@endpush