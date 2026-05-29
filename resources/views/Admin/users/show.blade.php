{{-- resources/views/admin/users/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="fas fa-user-circle mr-2"></i>Detail User: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- User Info Card -->
                <div class="md:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-orange-500 text-2xl"></i>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-900">{{ $user->name }}</h3>
                                    <p class="text-gray-600">{{ $user->email }}</p>
                                    
                                    <div class="mt-4 grid grid-cols-2 gap-4">
                                        <div>
                                            <p class="text-sm text-gray-500">Role</p>
                                            <p class="font-medium">{{ $user->getRoleName() }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Status</p>
                                            @if($user->is_active)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Aktif
                                            </span>
                                            @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Nonaktif
                                            </span>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">NIP</p>
                                            <p class="font-medium">{{ $user->nip ?? '-' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Dusun Akses</p>
                                            <p class="font-medium">{{ $user->dusun_access ?? 'Semua Dusun' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Card -->
                 {{-- resources/views/admin/users/show.blade.php --}}
<!-- Tambah di bagian bawah sebelum tombol action -->
<div class="card mt-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-user-shield mr-2"></i>Hak Akses
        </h5>
    </div>
    <div class="card-body">
        @if($user->role)
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Role:</strong> {{ $user->role->name }}</p>
                    <p><strong>Deskripsi:</strong> {{ $user->role->description }}</p>
                </div>
                <div class="col-md-6">
                    <!-- Info permissions count -->
                    @php
                        $permissionsCount = $user->role->menus->count();
                    @endphp
                    <p><strong>Total Menu yang bisa diakses:</strong> {{ $permissionsCount }}</p>
                    
                    @if(auth()->user()->hasRole('super_admin'))
                    <a href="{{ route('admin.users.permissions', $user->id) }}" 
                       class="btn btn-primary mt-2">
                        <i class="fas fa-cog mr-1"></i>Atur Hak Akses
                    </a>
                    @endif
                </div>
            </div>
            
            <!-- List menu yang bisa diakses -->
            @if($user->role->menus->isNotEmpty())
            <div class="mt-3">
                <h6>Menu yang dapat diakses:</h6>
                <div class="row">
                    @foreach($user->role->menus->take(6) as $menu)
                    <div class="col-md-4 mb-2">
                        <span class="badge bg-light text-dark">
                            <i class="{{ $menu->icon }} mr-1"></i>{{ $menu->name }}
                        </span>
                    </div>
                    @endforeach
                    @if($user->role->menus->count() > 6)
                    <div class="col-md-12">
                        <small class="text-muted">+ {{ $user->role->menus->count() - 6 }} menu lainnya</small>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        @else
            <p class="text-muted">User belum memiliki role.</p>
            <a href="{{ route('admin.users.edit', $user->id) }}" 
               class="btn btn-sm btn-warning">
                <i class="fas fa-edit mr-1"></i>Assign Role
            </a>
        @endif
    </div>
</div>
                <div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h4 class="font-medium text-gray-900 mb-4">Aksi</h4>
                            <div class="space-y-3">
                                <a href="{{ route('admin.users.edit', $user->id) }}" 
                                   class="w-full inline-flex items-center justify-center px-4 py-2 bg-orange-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-orange-600 focus:bg-orange-600 active:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <i class="fas fa-edit mr-2"></i>Edit User
                                </a>
                                
                                @if(auth()->user()->id != $user->id)
                                <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" 
                                            class="w-full inline-flex items-center justify-center px-4 py-2 {{ $user->is_active ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-500 hover:bg-green-600' }} border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150">
                                        <i class="fas fa-{{ $user->is_active ? 'ban' : 'check' }} mr-2"></i>
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                @endif
                                
                                <a href="{{ route('admin.users.index') }}" 
                                   class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>