<nav class="fixed w-full z-50 bg-darkBg/90 backdrop-blur-sm border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo -->
            <a href="{{ route('berandaindex') }}" class="flex-shrink-0 flex items-center gap-3 cursor-pointer">
                <div class="w-10 h-10 bg-primary rounded flex items-center justify-center text-darkBg font-bold text-xl">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <div>
                    <h1 class="text-white font-bold text-lg leading-tight">SIG KULINER</h1>
                    <p class="text-[10px] text-gray-400">Pemetaan Makanan Tradisional Tuban</p>
                </div>
            </a>
            
            <!-- Menu -->
            <div class="hidden md:block">
                <div class="flex items-baseline space-x-8">
                    <a href="{{ route('berandaindex') }}" class="text-gray-300 hover:text-white transition px-3 py-2 rounded-md text-sm font-medium">Beranda</a>
                    <a href="#jelajahipeta" class="text-primary border-b-2 border-primary pb-1 font-medium text-sm transition">Peta Interaktif</a>
                    <a href="#lihatmakanan" class="text-gray-300 hover:text-white transition px-3 py-2 rounded-md text-sm font-medium">Daftar Makanan</a>
                </div>
            </div>

            <!-- User / Login Button -->
            <div class="flex items-center gap-4">
                @auth
                    <div class="relative" id="profile-dropdown-container">
                        <button onclick="toggleDropdown()" class="flex items-center gap-2 bg-gray-800/50 hover:bg-gray-800 border border-gray-700 p-1.5 pr-3 rounded-full transition focus:outline-none group">
                            <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-darkBg font-bold uppercase text-sm border border-gray-600">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="text-xs font-medium text-gray-300 group-hover:text-white hidden sm:inline">
                                {{ Str::words(Auth::user()->name, 1, '') }}
                            </span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-gray-500 group-hover:text-gray-300"></i>
                        </button>

                        <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-cardBg border border-gray-800 rounded-xl shadow-xl z-50 py-2 overflow-hidden animate-fade-in">
                            <div class="px-4 py-2 border-b border-gray-800">
                                <p class="text-xs text-gray-400">Masuk sebagai</p>
                                <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                            </div>
                            
                            <a href="{{ route('postingmakananriwayat') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-300 hover:bg-gray-800 hover:text-primary transition">
                                <i class="fa-solid fa-clock-rotate-left text-xs w-4"></i> Riwayat Usulan
                            </a>
                            
                            @if(Auth::user()->can('access_panel'))
                            <a href="/admin" target="_blank" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-300 hover:bg-gray-800 hover:text-primary transition">
                                <i class="fa-solid fa-gauge text-xs w-4"></i> Panel Admin
                            </a>
                            @endif

                            <hr class="border-gray-800 my-1">

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-400 hover:bg-red-950/30 hover:text-red-300 transition text-left">
                                    <i class="fa-solid fa-right-from-bracket text-xs w-4"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="bg-transparent hover:bg-gray-800 border border-gray-700 hover:border-gray-600 text-white font-semibold px-4 py-2 rounded-xl text-sm transition shadow-md flex items-center gap-2">
                        <i class="fa-solid fa-right-to-bracket text-xs text-primary"></i> Masuk
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>