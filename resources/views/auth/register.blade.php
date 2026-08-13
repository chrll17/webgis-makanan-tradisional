<x-auth-layout>
    <x-slot:title>
        Daftar - SIG Kuliner Tuban
    </x-slot:title>
    <div class="w-full max-w-md py-8">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-white">Buat Akun Baru</h2>
            <p class="text-sm text-gray-400 mt-2">Bergabunglah untuk memetakan dan melestarikan kuliner Tuban.</p>
        </div>

        <div class="bg-cardBg border border-gray-800 rounded-2xl p-6 md:p-8 shadow-2xl">
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-user text-gray-500"></i>
                        </div>
                        <input id="name" type="text" name="name" autofocus placeholder="Nama Anda"
                            class="w-full pl-11 bg-darkerBg border border-gray-700 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition @error('name') is-invalid @enderror" value="{{ old('name') }}">

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-envelope text-gray-500"></i>
                        </div>
                        <input id="email" type="email" name="email" placeholder="nama@email.com"
                            class="w-full pl-11 bg-darkerBg border border-gray-700 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition @error('email') is-invalid @enderror" value="{{ old('email') }}">

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-gray-500"></i>
                        </div>
                        <input id="password" type="password" name="password" placeholder="Min. 8 karakter"
                            class="w-full pl-11 bg-darkerBg border border-gray-700 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition @error('password') is-invalid @enderror">

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Konfirmasi Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-shield-check text-gray-500"></i>
                        </div>
                        <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password"
                            class="w-full pl-11 bg-darkerBg border border-gray-700 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-primary hover:bg-primaryHover text-darkBg font-bold text-base py-3 rounded-xl transition shadow-[0_0_15px_rgba(255,184,0,0.2)]">
                        Daftar Akun
                    </button>
                </div>
            </form>
            
            <div class="mt-6 text-center text-sm text-gray-400 border-t border-gray-800 pt-6">
                Sudah punya akun? 
                <a href="{{ route('auth.showlogin') }}" class="text-primary hover:text-white font-semibold transition">Masuk di sini</a>
            </div>
        </div>        
    </div>
</x-auth-layout>