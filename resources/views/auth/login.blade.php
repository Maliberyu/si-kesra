<x-guest-layout>
    <!-- Custom Colors (sama seperti halaman utama) -->
    <style>
        :root {
            --sky-blue: #A7C7E7;
            --pale-cream: #FCF6D9;
            --warm-orange: #CC6633;
            --warm-tan: #D4A574;
            --forest-green: #1A5F3A;
            --forest-green-dark: #14532D;
            --soft-cream-alt: #F8F0E8;
        }

        .bg-sky-blue { background-color: var(--sky-blue); }
        .bg-warm-orange { background-color: var(--warm-orange); }
        .bg-forest-green { background-color: var(--forest-green); }
        .bg-forest-green-dark { background-color: var(--forest-green-dark); }

        .text-warm-orange { color: var(--warm-orange); }
        .text-forest-green { color: var(--forest-green); }

        .border-warm-orange { border-color: var(--warm-orange); }
        .ring-warm-orange { --tw-ring-color: var(--warm-orange); }
    </style>

    <!-- Full Background dengan Nuansa Hangat Desa -->
    <div class="min-h-screen flex items-center justify-center relative overflow-hidden bg-gradient-to-b from-sky-blue to-warm-orange">
        <!-- Background Foto Sawah Golden Sunrise (warm tone) -->
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-60"
             style="background-image: url('https://thumbs.dreamstime.com/b/golden-sunrise-over-terraced-rice-paddies-bali-breathtaking-panoramic-view-lush-green-rice-terraces-bali-indonesia-409830857.jpg');">
        </div>
        <!-- Overlay semi-transparan untuk kontras & kehangatan -->
        <div class="absolute inset-0 bg-gradient-to-b from-sky-blue/50 to-warm-orange/60"></div>

        <!-- Card Login Premium -->
        <div class="relative z-10 w-full max-w-md mx-auto bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl overflow-hidden border border-warm-tan/30">
            <!-- Header dengan Forest Green -->
            <div class="bg-forest-green text-white py-8 px-8 text-center">
                <!-- Logo Si-Kesra -->
                <div class="flex justify-center mb-4">
                    <svg width="64" height="64" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="login-sk-bg" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#fb923c"/>
                                <stop offset="100%" stop-color="#c2410c"/>
                            </linearGradient>
                            <linearGradient id="login-sk-gloss" x1="0" y1="0" x2="0" y2="18" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="white" stop-opacity="0.18"/>
                                <stop offset="100%" stop-color="white" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <rect width="40" height="40" rx="9" fill="url(#login-sk-bg)"/>
                        <rect width="40" height="20" rx="9" fill="url(#login-sk-gloss)"/>
                        <polyline points="7.5,22 20,8.5 32.5,22"
                                  stroke="white" stroke-width="1.8" fill="none"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="20" cy="8.5" r="2.3" fill="white"/>
                        <circle cx="7.5" cy="22" r="1.6" fill="white" opacity="0.7"/>
                        <circle cx="32.5" cy="22" r="1.6" fill="white" opacity="0.7"/>
                        <path d="M12 22 L12 33.5 L28 33.5 L28 22"
                              stroke="white" stroke-width="1.8" fill="none"
                              stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="14" y="31" width="3" height="2.5" rx="0.5" fill="white" opacity="0.6"/>
                        <rect x="18.5" y="29" width="3" height="4.5" rx="0.5" fill="white" opacity="0.8"/>
                        <rect x="23" y="27" width="3" height="6.5" rx="0.5" fill="white"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold">Login Sistem Informasi Kesra</h2>
                <p class="mt-2 text-lg opacity-90">Masuk sebagai Admin atau Staf Kesra</p>
            </div>

            <div class="p-8 pt-10">
                @if (session('status'))
                    <div class="mb-6 text-center text-sm text-forest-green bg-soft-cream-alt border border-warm-tan/50 rounded-lg px-4 py-3">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            required 
                            autofocus
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-warm-orange focus:border-warm-orange transition"
                            placeholder="admin@desa.id"
                        >
                        @error('email')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-warm-orange focus:border-warm-orange transition"
                            placeholder="********"
                        >
                        @error('password')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between mb-8">
                        <label class="flex items-center text-sm text-gray-600">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-warm-orange focus:ring-warm-orange mr-2">
                            Ingat saya
                        </label>
                    </div>

                    <!-- Tombol Login Warm Orange -->
                    <button 
                        type="submit"
                        class="w-full bg-warm-orange hover:bg-orange-700 text-white font-bold py-4 rounded-lg shadow-lg hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-warm-orange/50 transition duration-300 text-lg"
                    >
                        Masuk ke Si-Kesra
                    </button>
                </form>

                <p class="text-center text-xs text-gray-500 mt-10">
                    © {{ date('Y') }} Pemerintah Desa • Sistem Informasi Kesra
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>