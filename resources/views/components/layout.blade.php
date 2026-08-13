<!-- resources/views/components/layout.blade.php -->
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SIG KULINER - Pemetaan Makanan Tradisional Tuban' }}</title>
    
    <!-- Tailwind CSS & Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FontAwesome & Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Slot untuk tambahan CSS khusus per halaman (misal: Leaflet) -->
    {{ $styles ?? '' }}

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#FFB800',
                        primaryHover: '#E6A600',
                        darkBg: '#121212',
                        cardBg: '#1E1E1E',
                        darkerBg: '#0A0A0A'
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #121212; }
        ::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #555; }
        .hide-scrollbar::-webkit-scrollbar, .no-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar, .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Styling Custom Leaflet */
        .leaflet-popup-content-wrapper, .leaflet-popup-tip {
            background-color: #1E1E1E !important;
            color: #D1D5DB !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5) !important;
        }
        .leaflet-popup-content-wrapper { border: 1px solid #374151 !important; border-radius: 0.75rem !important; }
        .leaflet-popup-close-button { color: #FFB800 !important; }
        .leaflet-popup-content b { color: #FFFFFF !important; }
    </style>
</head>
<body class="bg-darkBg text-gray-300 font-sans antialiased min-h-screen flex flex-col pt-20">

    <!-- NAVBAR UNIVERSAL -->
    <nav class="fixed top-0 w-full z-50 bg-darkBg/90 backdrop-blur-sm border-b border-gray-800">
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

                <!-- Menu (Hanya tampil jika prop showMenu aktif atau di halaman beranda) -->
                @if($showMenu ?? false)
                <div class="hidden md:block">
                    <div class="flex items-baseline space-x-8">
                        <a href="{{ route('berandaindex') }}" class="text-gray-300 hover:text-white transition px-3 py-2 rounded-md text-sm font-medium">Beranda</a>
                        <a href="#jelajahipeta" class="text-primary border-b-2 border-primary pb-1 font-medium text-sm transition">Peta Interaktif</a>
                        <a href="#lihatmakanan" class="text-gray-300 hover:text-white transition px-3 py-2 rounded-md text-sm font-medium">Daftar Makanan</a>
                    </div>
                </div>
                @endif

                <!-- Tombol Kanan (Auth / Tombol Kembali) -->
                <div class="flex items-center gap-4">
                    @if($backButton ?? false)
                        <a href="{{ $backUrl ?? route('berandaindex') }}" class="text-gray-400 hover:text-white transition flex items-center gap-2 text-sm font-medium border border-gray-700 px-4 py-2 rounded-lg hover:border-gray-500">
                            <i class="fa-solid fa-arrow-left"></i> Kembali
                        </a>
                    @else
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

                                <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-cardBg border border-gray-800 rounded-xl shadow-xl z-50 py-2 overflow-hidden">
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
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- FOOTER (Opsional disembunyikan menggunakan prop :hideFooter="true") -->
    @unless($hideFooter ?? false)
    <footer class="bg-darkBg border-t border-gray-800 pt-16 pb-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-500 text-xs">&copy; 2026 SIG Kuliner Kabupaten Tuban. All rights reserved.</p>
                <p class="text-gray-500 text-xs">Dibuat dengan <i class="fa-solid fa-heart text-red-500 mx-1"></i> untuk melestarikan kuliner tradisional Tuban</p>
            </div>
        </div>
    </footer>
    @endunless

    <!-- Script Utama (Dropdown & Slot Tambahan) -->
    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('profile-dropdown');
            if (dropdown) dropdown.classList.toggle('hidden');
        }
        window.addEventListener('click', function(e) {
            const container = document.getElementById('profile-dropdown-container');
            const dropdown = document.getElementById('profile-dropdown');
            if (container && !container.contains(e.target) && dropdown) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
    
    <!-- Slot untuk tambahan JavaScript khusus per halaman (misal: EXIF.js / Leaflet) -->
    {{ $scripts ?? '' }}
</body>
</html>