<nav x-data="{ open: false }"
     class="sticky top-0 z-50 bg-white border-b border-orange-200 shadow-sm">

    <!-- Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- LEFT -->
            <div class="flex items-center gap-3">
                <!-- Logo / Title -->
                
                <!-- Desktop Menu -->
                <div class="hidden sm:flex items-center gap-4 ml-6">
                    <a href="{{ route('dashboard') }}"
                       class="text-gray-700 hover:text-orange-600 font-medium transition">
                        Beranda
                    </a>
                    
                    <!-- MENU USER MANAGEMENT (Hanya untuk admin) -->
                    @auth
                        @if(auth()->user()->hasAnyRole(['super_admin', 'admin_desa']))
                        <a href="{{ route('admin.users.index') }}"
                           class="text-gray-700 hover:text-orange-600 font-medium transition
                                  {{ request()->is('admin/users*') ? 'text-orange-600 font-semibold' : '' }}">
                            User Management
                        </a>
                        @endif
                    @endauth
                    
                    <a href="#"
                       class="text-gray-700 hover:text-orange-600 font-medium transition">
                        Profil Kesra
                    </a>
                    <a href="#"
                       class="text-gray-700 hover:text-orange-600 font-medium transition">
                        Kegiatan
                    </a>
                </div>
            </div>

            <!-- RIGHT (Desktop) -->
            <div class="hidden sm:flex items-center gap-3">
                @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="flex items-center gap-2 px-4 py-2 rounded-full
                                   bg-orange-500 text-white font-medium
                                   hover:bg-orange-600 transition shadow">
                            <span>{{ Auth::user()->name }}</span>
                            
                            <!-- Badge Role - FIXED -->
                            @php
                                // Get role name safely
                                $roleName = auth()->user()->getRoleName();
                            @endphp
                            <span class="text-xs bg-white text-orange-500 px-2 py-0.5 rounded-full">
                                {{ $roleName }}
                            </span>
                            
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- User Info -->
                        <div class="px-4 py-2 border-b">
                            <div class="font-medium">{{ Auth::user()->name }}</div>
                            <div class="text-sm text-gray-600">{{ Auth::user()->email }}</div>
                            @php
                                $roleName = auth()->user()->getRoleName();
                            @endphp
                            <div class="text-xs mt-1">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-orange-100 text-orange-800">
                                    {{ $roleName }}
                                </span>
                            </div>
                        </div>
                        
                        <x-dropdown-link :href="route('profile.edit')">
                            <i class="fas fa-user-circle mr-2"></i>Profile
                        </x-dropdown-link>
                        
                        <!-- Admin Menu -->
                        @if(auth()->user()->hasAnyRole(['super_admin', 'admin_desa']))
                        <x-dropdown-link :href="route('admin.users.index')">
                            <i class="fas fa-users mr-2"></i>User Management
                        </x-dropdown-link>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
                @else
                <a href="{{ route('login') }}"
                   class="px-4 py-2 rounded-full bg-orange-500 text-white font-medium
                          hover:bg-orange-600 transition shadow">
                    Masuk
                </a>
                @endauth
            </div>

            <!-- HAMBURGER (Mobile) -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open"
                        class="p-2 rounded-lg text-orange-600 hover:bg-orange-100 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- MOBILE MENU -->
    <div x-show="open" x-transition
         class="sm:hidden bg-white border-t border-orange-200 shadow-lg">

        <div class="px-4 py-4 space-y-2">
            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-orange-100">
                Beranda
            </a>
            
            <!-- MOBILE: USER MANAGEMENT MENU -->
            @auth
                @if(auth()->user()->hasAnyRole(['super_admin', 'admin_desa']))
                <a href="{{ route('admin.users.index') }}"
                   class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-orange-100
                          {{ request()->is('admin/users*') ? 'bg-orange-50 text-orange-600' : '' }}">
                    User Management
                </a>
                @endif
            @endauth
            
            <a href="#"
               class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-orange-100">
                Profil Kesra
            </a>
            <a href="#"
               class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-orange-100">
                Kegiatan
            </a>

            <div class="border-t pt-3">
                @auth
                <div class="mb-3">
                    <div class="text-sm text-gray-600 font-medium">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-gray-500">{{ Auth::user()->email }}</div>
                    @php
                        $roleName = auth()->user()->getRoleName();
                    @endphp
                    <div class="mt-1">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-orange-100 text-orange-800">
                            {{ $roleName }}
                        </span>
                    </div>
                </div>
                
                <!-- Mobile: Admin Links -->
                @if(auth()->user()->hasAnyRole(['super_admin', 'admin_desa']))
                <a href="{{ route('admin.users.index') }}"
                   class="block w-full text-left px-3 py-2 mb-2 rounded-lg
                          text-orange-600 bg-orange-50 hover:bg-orange-100 transition">
                    <i class="fas fa-users mr-2"></i>User Management
                </a>
                @endif
                
                <a href="{{ route('profile.edit') }}"
                   class="block w-full text-left px-3 py-2 mb-2 rounded-lg
                          text-gray-700 hover:bg-gray-100 transition">
                    <i class="fas fa-user-circle mr-2"></i>Profile
                </a>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-3 py-2 rounded-lg
                                   text-white bg-orange-500 hover:bg-orange-600 transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}"
                   class="block text-center px-3 py-2 rounded-lg
                          text-white bg-orange-500 hover:bg-orange-600 transition">
                    Masuk
                </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@push('styles')
<style>
    /* Active menu indicator */
    .active-menu {
        position: relative;
        color: #ea580c !important;
        font-weight: 600;
    }
    
    .active-menu:after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 100%;
        height: 2px;
        background-color: #ea580c;
        border-radius: 2px;
    }
</style>
@endpush

@push('scripts')
<script>
    // Add active class to current menu
    document.addEventListener('DOMContentLoaded', function() {
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('nav a');
        
        navLinks.forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active-menu');
            }
        });
    });
</script>
@endpush