<x-auth-layout>
    <x-slot:title>
        Masuk - SIG Kuliner Tuban
    </x-slot:title>
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-3 justify-center mb-4 cursor-pointer">
                <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-darkBg font-bold text-2xl shadow-lg shadow-primary/20">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
            </a>
            <h2 class="text-2xl font-bold text-white">Selamat Datang Kembali</h2>
            <p class="text-sm text-gray-400 mt-2">Masuk untuk mulai berkontribusi pada peta kuliner Tuban.</p>
        </div>

        <div class="bg-cardBg border border-gray-800 rounded-2xl p-6 md:p-8 shadow-2xl">
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-envelope text-gray-500"></i>
                        </div>
                        <input id="email" type="email" name="email" required autofocus placeholder="nama@email.com"
                            class="w-full pl-11 bg-darkerBg border border-gray-700 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition" value="{{ old('email') }}">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-400">Password</label>
                        <a href="#" class="text-xs text-primary hover:text-primaryHover transition">Lupa password?</a>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-gray-500"></i>
                        </div>
                        <input id="password" type="password" name="password" required placeholder="••••••••"
                            class="w-full pl-11 bg-darkerBg border border-gray-700 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition @error('password') is-invalid @enderror">

                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded bg-darkerBg border-gray-700 text-primary focus:ring-primary focus:ring-offset-darkBg">
                    <label for="remember_me" class="ml-2 block text-sm text-gray-400">
                        Ingat saya
                    </label>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-primary hover:bg-primaryHover text-darkBg font-bold text-base py-3 rounded-xl transition shadow-[0_0_15px_rgba(255,184,0,0.2)]">
                        Masuk
                    </button>
                </div>
            </form>

            <!-- ====== AWAL TOMBOL LOGIN GOOGLE ====== -->
            <div class="mt-6 flex items-center justify-center space-x-4">
                <span class="h-px w-full bg-gray-800"></span>
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 whitespace-nowrap">Atau masuk dengan</span>
                <span class="h-px w-full bg-gray-800"></span>
            </div>

            <div class="mt-6">
                <a href="{{ route('google.login') }}" class="w-full bg-darkerBg border border-gray-700 hover:border-gray-500 hover:bg-gray-800 text-white font-semibold text-base py-3 rounded-xl transition flex items-center justify-center gap-3">
                    <i class="fa-brands fa-google text-[#EA4335]"></i>
                    Google
                </a>
            </div>
            <!-- ====== AKHIR TOMBOL LOGIN GOOGLE ====== -->
            
            <div class="mt-6 text-center text-sm text-gray-400 border-t border-gray-800 pt-6">
                Belum punya akun? 
                <a href="{{ route('auth.showregister') }}" class="text-primary hover:text-white font-semibold transition">Daftar sekarang</a>
            </div>
        </div>
        
        <div class="text-center mt-6">
            <a href="{{ route('berandaindex') }}" class="text-sm text-gray-500 hover:text-white transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Peta
            </a>
        </div>
    </div>
</x-auth-layout>