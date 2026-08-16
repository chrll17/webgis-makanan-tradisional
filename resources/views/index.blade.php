<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIG KULINER - Pemetaan Makanan Tradisional Tuban</title>
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
    <!-- Leaflet MarkerCluster CSS & JS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.Default.min.css" />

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

        .leaflet-popup-content-wrapper, .leaflet-popup-tip {
            background-color: #1E1E1E !important; 
            color: #D1D5DB !important; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5) !important;
        }
        .leaflet-popup-content-wrapper {
            border: 1px solid #374151 !important; 
            border-radius: 0.75rem !important;
        }
        .leaflet-popup-close-button {
            color: #FFB800 !important; 
        }
        .leaflet-popup-content b {
            color: #FFFFFF !important;
        }

        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-darkBg text-gray-300 font-sans antialiased">

    <!-- NAVBAR -->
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

                <!-- Menu Desktop -->
                <div class="hidden md:block">
                    <div class="flex items-baseline space-x-8">
                        <a href="#beranda" class="nav-item text-gray-300 hover:text-white transition px-3 py-2 rounded-md text-sm font-medium">Beranda</a>
                        <a href="#jelajahipeta" class="nav-item text-gray-300 hover:text-white transition px-3 py-2 rounded-md text-sm font-medium">Peta</a>
                        <a href="#lihatmakanan" class="nav-item text-gray-300 hover:text-white transition px-3 py-2 rounded-md text-sm font-medium">Daftar Makanan</a>
                    </div>
                </div>

                <!-- Button Actions & Mobile Toggle -->
                <div class="flex items-center gap-3 sm:gap-4">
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
                        <a href="{{ route('login') }}" class="bg-transparent hover:bg-gray-800 border border-gray-700 hover:border-gray-600 text-white font-semibold px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl text-xs sm:text-sm transition shadow-md flex items-center gap-2">
                            <i class="fa-solid fa-right-to-bracket text-primary"></i> Masuk
                        </a>
                    @endauth

                    <!-- Mobile Menu Button (Hamburger) -->
                    
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        
    </nav>

    <!-- HERO SECTION -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden" id="beranda">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0" >
            <img src="https://images.unsplash.com/photo-1542314831-c6a4d14fa0fa?q=80&w=2070&auto=format&fit=crop" alt="Background Tuban" class="w-full h-full object-cover opacity-30">
            <div class="absolute inset-0 bg-gradient-to-r from-darkBg via-darkBg/90 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:w-2/3">
                <p class="text-primary font-semibold tracking-wider text-xs sm:text-sm mb-3">SISTEM INFORMASI GEOGRAFIS</p>
                <h2 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6">
                    Pemetaan Makanan<br>Tradisional<br>Kabupaten Tuban
                </h2>
                <p class="text-gray-400 text-base sm:text-lg mb-8 max-w-xl line-clamp-3">
                    Jelajahi kekayaan kuliner tradisional Tuban melalui peta interaktif. Temukan lokasi, cerita, dan kelezatan makanan khas di setiap penjuru daerah.
                </p>
                <div class="flex flex-wrap gap-4 mb-12">
                    <a href="#jelajahipeta" class="bg-primary hover:bg-primaryHover text-darkBg font-semibold px-6 py-3 rounded-md flex items-center gap-2 transition w-full sm:w-auto justify-center">
                        <i class="fa-solid fa-location-dot"></i> Jelajahi Peta
                    </a>
                    <a href="#lihatmakanan" class="border border-gray-500 hover:border-white text-white font-medium px-6 py-3 rounded-md flex items-center gap-2 transition w-full sm:w-auto justify-center">
                        <i class="fa-solid fa-utensils"></i> Lihat Makanan
                    </a>
                </div>

                <!-- Stats -->
                <div class="flex flex-wrap gap-8 sm:gap-10 border-t border-gray-800 pt-8">
                    <div>
                        <div class="flex items-center gap-2 text-primary mb-1">
                            <i class="fa-solid fa-location-dot text-xl"></i>
                            <span class="text-3xl font-bold text-white">{{ $totalPersebaran ?? 0 }}</span>
                        </div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Lokasi Tersebar</p>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 text-primary mb-1">
                            <i class="fa-solid fa-bowl-food text-xl"></i>
                            <span class="text-3xl font-bold text-white">{{ $totalMakanan ?? 0 }}</span>
                        </div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Makanan Tradisional</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PETA SECTION --}}
    <section class="py-6 bg-darkBg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Panel Kontrol Spasial -->
            <div class="bg-cardBg p-3 rounded-xl shadow-lg border border-gray-700 mb-4 flex flex-col sm:flex-row flex-wrap items-start sm:items-center gap-3 text-xs text-gray-200">
                <span class="font-bold text-primary flex items-center gap-1">
                    <i class="fa-solid fa-location-crosshairs"></i> Radar Kuliner:
                </span>
                
                <select id="select-radius" class="bg-gray-800 border border-gray-600 rounded px-2 py-1.5 w-full sm:w-auto text-white focus:outline-none focus:border-primary">
                    <option value="1000">Radius 1 KM</option>
                    <option value="3000" selected>Radius 3 KM</option>
                    <option value="5000">Radius 5 KM</option>
                    <option value="10000">Radius 10 KM</option>
                </select>

                <div class="flex gap-2 w-full sm:w-auto">
                    <button id="btn-gps-search" type="button" class="flex-1 sm:flex-none bg-primary hover:bg-primaryHover text-darkBg font-bold px-3 py-1.5 rounded transition shadow flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-satellite-dish"></i> Cari Sekitar
                    </button>

                    <button id="btn-reset-gps" type="button" class="bg-red-600 hover:bg-red-700 text-white font-bold px-3 py-1.5 rounded transition shadow hidden flex items-center justify-center">
                        <i class="fa-solid fa-xmark"></i> Reset
                    </button>
                </div>
            </div>

            <!-- Canvas Peta -->
            <div class="relative rounded-2xl overflow-hidden border border-gray-700 shadow-2xl mb-8" id="jelajahipeta">
                <!-- Search Box Overlay -->
                <div class="absolute top-4 left-4 right-4 sm:right-auto sm:w-96 z-[30] space-y-2 pointer-events-auto">
                    <div class="relative flex items-center bg-cardBg/95 backdrop-blur-md border border-gray-700 rounded-xl shadow-2xl overflow-hidden focus-within:border-primary transition duration-300">
                        <div class="pl-4 text-gray-400">
                            <i class="fa-solid fa-magnifying-glass text-primary"></i>
                        </div>
                        <input type="text" 
                            id="input-search-makanan"
                            placeholder="Cari sebaran Ampo, Dumbek..." 
                            class="w-full bg-transparent py-3 px-3 text-xs sm:text-sm text-white placeholder-gray-400 focus:outline-none">
                        <button id="btn-clear-search" class="hidden pr-4 text-gray-500 hover:text-white transition">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <!-- Filter Cepat -->
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 no-scrollbar text-xs">
                        <button onclick="filterPeta('semua', this)" class="bg-primary text-darkBg font-bold px-3 py-1.5 rounded-lg border border-primary shadow transition whitespace-nowrap">
                            Semua
                        </button>
                        <button onclick="filterPeta('Ampo', this)" class="bg-cardBg/90 hover:bg-gray-800 text-gray-300 font-medium px-3 py-1.5 rounded-lg border border-gray-700 backdrop-blur-sm transition whitespace-nowrap">
                            Ampo
                        </button>
                        <button onclick="filterPeta('Dumbek', this)" class="bg-cardBg/90 hover:bg-gray-800 text-gray-300 font-medium px-3 py-1.5 rounded-lg border border-gray-700 backdrop-blur-sm transition whitespace-nowrap">
                            Dumbek
                        </button>
                    </div>
                </div>

                <!-- Map Canvas -->
                <div id="map" class="w-full h-[500px] lg:h-[600px] z-10"></div>
            
                <!-- Floating Usulan Button -->
                <div class="absolute bottom-6 left-6 z-[20]">
                    <a href="{{ route('postingmakananindex') }}" class="bg-primary hover:bg-primaryHover text-darkBg font-bold px-6 py-3 rounded-full flex items-center gap-2 shadow-lg transition">
                        <i class="fa-solid fa-location-dot"></i> Usulkan Titik Baru
                    </a>
                </div>
            </div>

            <!-- Bagian Grid Bawah (Daftar & Usulan) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8" id="lihatmakanan">
                
                {{-- KONTAINER DAFTAR MAKANAN --}}
                <div class="lg:col-span-2 rounded-2xl p-4 sm:p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg sm:text-xl font-bold text-white"><i class="fa-solid fa-fire text-orange-500 mr-2"></i>Daftar Makanan</h3>
                    </div>
                    
                    <div class="flex items-center gap-2 sm:gap-3 relative">
                        <button id="btn-prev-daftar" class="hidden sm:flex w-9 h-9 rounded-full border border-primary text-primary items-center justify-center hover:bg-primary hover:text-darkBg transition flex-shrink-0 z-10 bg-darkBg">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>

                        <div id="carousel-daftar" class="flex overflow-x-auto gap-4 pb-4 flex-grow snap-x scroll-smooth hide-scrollbar w-full">
                            @forelse($daftarMakanan ?? [] as $item)
                                @php
                                    $fotoUrl = 'https://via.placeholder.com/500x300?text=No+Image';
                                    if (!empty($item->foto)) {
                                        if (is_array($item->foto) && count($item->foto) > 0) {
                                            $fotoUrl = asset('storage/' . $item->foto[0]);
                                        } elseif (is_string($item->foto)) {
                                            $decoded = json_decode($item->foto, true);
                                            if (is_array($decoded) && count($decoded) > 0) {
                                                $fotoUrl = asset('storage/' . $decoded[0]);
                                            } else {
                                                $fotoUrl = asset('storage/' . $item->foto);
                                            }
                                        }
                                    }
                                @endphp

                                <div class="flex-none w-64 sm:w-72 snap-start bg-cardBg rounded-xl overflow-hidden border border-gray-700 hover:border-gray-500 transition group shadow-lg flex flex-col justify-between">
                                    <div>
                                        <div class="h-40 overflow-hidden relative bg-gray-900">
                                            <img src="{{ $fotoUrl }}" 
                                                 alt="{{ $item->makanan->nama_makanan ?? 'Kuliner' }}" 
                                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                                                 onerror="this.src='https://via.placeholder.com/500x300?text=Error+Image'">
                                            <span class="absolute top-2 right-2 bg-darkBg/80 backdrop-blur-sm text-primary text-[10px] font-bold px-2 py-0.5 rounded border border-gray-700">Kuliner</span>
                                        </div>
                                        <div class="p-4">
                                            <h4 class="text-base font-bold text-white mb-1 truncate">{{ $item->makanan->nama_makanan ?? 'Tanpa Nama' }}</h4>
                                            <p class="text-[11px] text-primary mb-2 flex items-center gap-1 truncate">
                                                <i class="fa-solid fa-location-dot"></i> {{ $item->lokasi->nama_tempat ?? 'Lokasi Tuban' }}
                                            </p>
                                            <p class="text-xs text-gray-400 mb-3 line-clamp-2">
                                                {{ $item->deskripsi ?? 'Tidak ada deskripsi tersedia.' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="px-4 pb-4 pt-0">
                                        <a href="{{ route('detailmakanan', $item->id) }}" class="text-primary text-xs font-medium hover:text-white flex items-center gap-1 transition">
                                            Lihat Detail <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="w-full text-center py-12 bg-cardBg rounded-xl border border-gray-800 text-gray-500">
                                    <i class="fa-solid fa-utensils text-2xl mb-2"></i>
                                    <p class="text-xs">Belum ada daftar makanan tradisional yang terverifikasi.</p>
                                </div>
                            @endforelse
                        </div>

                        <button id="btn-next-daftar" class="hidden sm:flex w-9 h-9 rounded-full border border-primary text-primary items-center justify-center hover:bg-primary hover:text-darkBg transition flex-shrink-0 z-10 bg-darkBg">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                {{-- FEED USULAN WARGA --}}
                <div class="lg:col-span-1 flex flex-col mt-8 lg:mt-0">
                    <div class="mb-5 border-b border-gray-800 pb-4">
                        <h3 class="text-lg sm:text-xl font-bold text-white flex items-center gap-3">
                            <i class="fa-solid fa-users text-amber-500"></i> Usulan Warga
                        </h3>
                        <p class="text-xs text-gray-400 mt-1.5">Daftar kuliner yang baru saja dibagikan oleh komunitas.</p>
                    </div>
                
                    <div class="max-h-[500px] lg:max-h-[600px] overflow-y-auto pr-2 feed-scroll space-y-4 pb-4">
                        @forelse($usulanlist ?? [] as $usulan)
                            <!-- Isi Card Usulan persis sama seperti milik Anda sebelumnya -->
                            <div class="bg-cardBg border border-gray-800 rounded-2xl p-4 shadow-md hover:border-gray-700 transition group">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 bg-blue-900 rounded-full flex items-center justify-center text-blue-300 font-bold text-sm uppercase flex-shrink-0">
                                            {{ substr($usulan->user->name ?? $usulan->nama_pengusul ?? 'A', 0, 1) }}
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="text-white font-semibold text-xs truncate">{{ $usulan->user->name ?? $usulan->nama_pengusul ?? 'Anonim' }}</h4>
                                            <p class="text-[10px] text-gray-500 truncate">{{ $usulan->created_at->diffForHumans() }} &bull; Mengusulkan</p>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0">
                                        @if($usulan->status == 'pending')
                                            <span class="bg-gray-800 text-gray-300 text-[9px] font-bold px-2 py-1 rounded uppercase tracking-wider">Menunggu</span>
                                        @elseif($usulan->status == 'approved')
                                            <span class="bg-green-900/20 text-green-400 text-[9px] font-bold px-2 py-1 rounded uppercase tracking-wider border border-green-800/60">Verifikasi</span>
                                        @elseif($usulan->status == 'rejected')
                                            <span class="bg-red-900/20 text-red-400 text-[9px] font-bold px-2 py-1 rounded uppercase tracking-wider border border-red-800/60">Ditolak</span>
                                        @endif
                                    </div>
                                </div>
                                <h5 class="text-sm font-bold text-amber-500 mb-1 uppercase tracking-wide">{{ $usulan->nama_makanan }}</h5>
                                <p class="text-xs text-gray-300 mb-3 leading-relaxed line-clamp-2">{{ Str::limit($usulan->deskripsi, 100) }}</p>
                                @if(!empty($usulan->foto) && is_array($usulan->foto) && count($usulan->foto) > 0)
                                    <div class="relative group/slider rounded-xl overflow-hidden mb-3 border border-gray-800 bg-gray-900 h-36">
                                        
                                        @if(count($usulan->foto) > 1)
                                        <div id="counter-{{ $usulan->id }}" class="absolute top-2 right-2 bg-darkBg/70 text-white text-[9px] font-medium px-2 py-0.5 rounded-full backdrop-blur-sm z-20 border border-gray-700">
                                            <i class="fa-regular fa-images mr-1 text-primary"></i> <span class="current-slide">1</span> / {{ count($usulan->foto) }}
                                        </div>
                                        @endif

                                        <div id="slider-{{ $usulan->id }}" class="flex overflow-x-auto snap-x snap-mandatory no-scrollbar w-full h-full scroll-smooth">
                                            @foreach($usulan->foto as $path)
                                            <div class="w-full h-full flex-shrink-0 snap-center relative">
                                                <img src="{{ asset('storage/' . $path) }}" alt="{{ $usulan->nama_makanan }}" class="w-full h-full object-cover">
                                            </div>
                                            @endforeach
                                        </div>

                                        @if(count($usulan->foto) > 1)
                                        <button id="btn-prev-{{ $usulan->id }}" onclick="geserFoto('{{ $usulan->id }}', -1)" 
                                                class="hidden absolute left-1.5 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-darkBg/60 text-white items-center justify-center opacity-0 group-hover/slider:opacity-100 transition-all hover:bg-primary hover:text-darkBg z-20 border border-gray-700 hover:border-primary">
                                            <i class="fa-solid fa-chevron-left text-[10px]"></i>
                                        </button>
                                        
                                        <!-- Tombol Kanan (Next) - Mempertahankan 'flex' -->
                                        <button id="btn-next-{{ $usulan->id }}" onclick="geserFoto('{{ $usulan->id }}', 1)" 
                                                class="flex absolute right-1.5 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-darkBg/60 text-white items-center justify-center opacity-0 group-hover/slider:opacity-100 transition-all hover:bg-primary hover:text-darkBg z-20 border border-gray-700 hover:border-primary">
                                            <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                        </button>
                                        @endif
                                    </div>
                                @endif

                                <div class="flex flex-col gap-1 border-t border-gray-800/60 pt-2.5 mt-2">
                                    <div class="flex items-center justify-between text-[11px] text-gray-400">
                                        <span class="flex items-center gap-1.5 truncate">
                                            <i class="fa-solid fa-map-pin text-red-500 text-[10px]"></i> {{ $usulan->nama_tempat ?? $usulan->kecamatan ?? 'Tuban' }}
                                        </span>
                                    </div>
                                    
                                    @if($usulan->status == 'rejected' && $usulan->catatan_validasi)
                                    <div class="text-[10px] text-red-400 italic text-right mt-0.5">
                                        Catatan: {{ $usulan->catatan_validasi }}
                                    </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12 bg-cardBg border border-gray-800 rounded-2xl flex flex-col items-center justify-center">
                                <div class="text-gray-500 mb-2"><i class="fa-solid fa-plate-wheat text-2xl"></i></div>
                                <h4 class="text-white font-semibold text-xs">Belum ada usulan kuliner</h4>
                                <p class="text-[11px] text-gray-500 mt-1">Jadilah yang pertama mengusulkan kuliner tradisional!</p>
                            </div>
                        @endforelse

                        @if(isset($usulanlist) && count($usulanlist) > 0)
                        <div class="text-center py-2">
                            <p class="text-[11px] text-gray-600"><i class="fa-solid fa-check-circle mr-1"></i> Semua usulan telah ditampilkan</p>
                        </div>
                        @endif
                        
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Script Leaflet (Biarkan seperti milik Anda) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/leaflet.markercluster.js"></script>
    
    <script>
        // 1. Fungsi global untuk tombol panah (menggeser galeri usulan warga)
        window.geserFoto = function(usulanId, arah) {
            const slider = document.getElementById('slider-' + usulanId);
            if (slider) {
                const scrollAmount = slider.clientWidth;
                slider.scrollBy({ left: arah * scrollAmount, behavior: 'smooth' });
            }
        };

        document.addEventListener("DOMContentLoaded", function() {
            // KODE PETA & LOGIKA BAWAAN ANDA (TETAP SAMA SEPERTI SEBELUMNYA)
            const map = L.map('map', { zoomControl: false }).setView([-6.8976, 112.0649], 12); 
            L.control.zoom({ position: 'bottomright' }).addTo(map);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
                        
            const dataKuliner = @json($makanans ?? []);
            const markers = L.markerClusterGroup({ spiderfyOnMaxZoom: true, showCoverageOnHover: false, zoomToBoundsOnClick: true });
            let daftarPencarian = [];

            // 4. Looping data dan pasang marker di atas peta
            dataKuliner.forEach(item => {
                const lat = parseFloat(item.latitude);
                const lng = parseFloat(item.longitude);

                // Pastikan koordinat valid dan berupa angka
                if (!isNaN(lat) && !isNaN(lng)) {
                    const marker = L.marker([lat, lng]);

                    // --- SMART PHOTO HANDLER ---
                    let fotoUrl = 'https://via.placeholder.com/300x200?text=No+Image';
                    if (item.foto) {
                        if (Array.isArray(item.foto) && item.foto.length > 0) {
                            fotoUrl = `/storage/${item.foto[0]}`;
                        } else if (typeof item.foto === 'string') {
                            try {
                                const parsed = JSON.parse(item.foto);
                                if (Array.isArray(parsed) && parsed.length > 0) {
                                    fotoUrl = `/storage/${parsed[0]}`;
                                } else {
                                    fotoUrl = `/storage/${item.foto}`;
                                }
                            } catch (e) {
                                fotoUrl = `/storage/${item.foto}`;
                            }
                        }
                    }

                    // Desain Popup yang disesuaikan dengan Dark Mode Card
                    const popupContent = `
                        <div class="w-60 font-sans bg-cardBg text-gray-200">
                            <div class="relative h-32 w-full bg-gray-800 overflow-hidden">
                                <img src="${fotoUrl}" alt="${item.nama_makanan}" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/300x200?text=Error+Image'">
                                <span class="absolute top-2 right-2 bg-primary text-darkBg text-[10px] font-bold px-2 py-0.5 rounded shadow uppercase">
                                    Kuliner Tuban
                                </span>
                            </div>
                            <div class="p-3">
                                <h4 class="font-bold text-base text-white mb-1 leading-snug">${item.nama_makanan}</h4>
                                <p class="text-xs text-primary font-semibold mb-2 flex items-center gap-1.5">
                                    <i class="fa-solid fa-store"></i> ${item.nama_tempat ?? 'Lokasi Kuliner'}
                                </p>
                                <p class="text-xs text-gray-300 line-clamp-2 mb-3">${item.deskripsi ?? ''}</p>
                                <a href="/detailmakanan/${item.id}" class="block w-full text-center bg-primary hover:bg-primaryHover text-darkBg text-xs font-bold py-2 rounded-lg transition shadow">
                                    Lihat Detail & Rute <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    `;

                    marker.bindPopup(popupContent);

                    // Masukkan marker ke dalam GRUP KLASTER
                    markers.addLayer(marker);

                    // --- TAMBAHAN BARU: Simpan referensi ke array pencarian ---
                    daftarPencarian.push({
                        marker: marker,
                        nama_makanan: item.nama_makanan.toLowerCase(),
                        nama_tempat: (item.nama_tempat || '').toLowerCase(),
                        deskripsi: (item.deskripsi || '').toLowerCase(),
                        latlng: [lat, lng]
                    });
                }
            });

            // Masukkan seluruh grup klaster ke dalam peta sekaligus
            map.addLayer(markers);

            // --- FITUR RADAR KULINER (SPATIAL BUFFER POSTGIS) ---
            let userMarker = null;
            let radiusCircle = null;

            const btnGps = document.getElementById('btn-gps-search');
            const btnResetGps = document.getElementById('btn-reset-gps');
            const selectRadius = document.getElementById('select-radius');

            if (btnGps) {
                btnGps.addEventListener('click', function() {
                    if (!navigator.geolocation) {
                        alert('Browser Anda tidak mendukung fitur GPS Geolocation.');
                        return;
                    }

                    btnGps.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Melacak GPS...';
                    btnGps.disabled = true;

                    navigator.geolocation.getCurrentPosition(function(position) {
                        const userLat = position.coords.latitude;
                        const userLng = position.coords.longitude;
                        const radiusMeter = parseInt(selectRadius.value);

                        // Panggil API Laravel dengan fungsi Spasial PostGIS ST_DWithin
                        fetch(`/terdekat?lat=${userLat}&lng=${userLng}&radius=${radiusMeter}`)
                            .then(response => response.json())
                            .then(res => {
                                btnGps.innerHTML = '<i class="fa-solid fa-satellite-dish"></i> Cari di Sekitar Saya';
                                btnGps.disabled = false;
                                btnResetGps.classList.remove('hidden');

                                if (res.status === 'success') {
                                    // Bersihkan marker lama dan lingkaran radius sebelumnya
                                    markers.clearLayers();
                                    if (userMarker) map.removeLayer(userMarker);
                                    if (radiusCircle) map.removeLayer(radiusCircle);

                                    // Gambar titik GPS posisi User di peta
                                    userMarker = L.marker([userLat, userLng], {
                                        icon: L.divIcon({
                                            className: 'custom-gps-icon',
                                            html: `<div class="w-4 h-4 bg-red-500 border-2 border-white rounded-full shadow-lg animate-pulse"></div>`,
                                            iconSize: [16, 16],
                                            iconAnchor: [8, 8]
                                        })
                                    }).addTo(map).bindPopup('<b class="text-xs">📍 Posisi Anda Sekarang</b>').openPopup();

                                    // Gambar lingkaran batas radius (Spatial Buffer)
                                    radiusCircle = L.circle([userLat, userLng], {
                                        color: '#FFB800',
                                        fillColor: '#FFB800',
                                        fillOpacity: 0.15,
                                        radius: radiusMeter,
                                        weight: 2,
                                        dashArray: '5, 5'
                                    }).addTo(map);

                                    // Render marker hasil filter PostGIS ke dalam peta
                                    res.data.forEach(item => {
                                        const lat = parseFloat(item.latitude);
                                        const lng = parseFloat(item.longitude);

                                        if (!isNaN(lat) && !isNaN(lng)) {
                                            const marker = L.marker([lat, lng]);

                                            let teksJarak = Math.round(item.jarak_meter) + ' meter';
                                            if (item.jarak_meter >= 1000) {
                                                teksJarak = (item.jarak_meter / 1000).toFixed(1) + ' KM';
                                            }

                                            let fotoUrl = 'https://via.placeholder.com/300x200?text=No+Image';
                                            if (item.foto) {
                                                if (Array.isArray(item.foto) && item.foto.length > 0) {
                                                    fotoUrl = `/storage/${item.foto[0]}`;
                                                } else if (typeof item.foto === 'string') {
                                                    try {
                                                        const parsed = JSON.parse(item.foto);
                                                        if (Array.isArray(parsed) && parsed.length > 0) fotoUrl = `/storage/${parsed[0]}`;
                                                        else fotoUrl = `/storage/${item.foto}`;
                                                    } catch (e) {
                                                        fotoUrl = `/storage/${item.foto}`;
                                                    }
                                                }
                                            }

                                            const popupContent = `
                                                <div class="w-60 font-sans bg-cardBg text-gray-200">
                                                    <div class="relative h-32 w-full bg-gray-800 overflow-hidden">
                                                        <img src="${fotoUrl}" alt="${item.nama_makanan}" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/300x200?text=Error+Image'">
                                                        <span class="absolute top-2 right-2 bg-red-600 text-white text-[10px] font-bold px-2 py-0.5 rounded shadow">
                                                            🚀 Jarak: ${teksJarak}
                                                        </span>
                                                    </div>
                                                    <div class="p-3">
                                                        <h4 class="font-bold text-base text-white mb-1 leading-snug">${item.nama_makanan}</h4>
                                                        <p class="text-xs text-primary font-semibold mb-2 flex items-center gap-1.5">
                                                            <i class="fa-solid fa-store"></i> ${item.nama_tempat ?? 'Lokasi Kuliner'}
                                                        </p>
                                                        <a href="/detailmakanan/${item.id}" class="block w-full text-center bg-primary hover:bg-primaryHover text-darkBg text-xs font-bold py-2 rounded-lg transition shadow">
                                                            Lihat Detail <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            `;

                                            marker.bindPopup(popupContent);
                                            markers.addLayer(marker);
                                        }
                                    });

                                    // Zoom peta agar pas dengan lingkaran radius
                                    map.fitBounds(radiusCircle.getBounds(), { padding: [30, 30] });
                                }
                            })
                            .catch(err => {
                                console.error("Error PostGIS Query:", err);
                                alert("Gagal mengambil data spasial dari server. Pastikan rute API sudah terdaftar.");
                                btnGps.innerHTML = '<i class="fa-solid fa-satellite-dish"></i> Cari di Sekitar Saya';
                                btnGps.disabled = false;
                            });
                    }, function(error) {
                        alert('Gagal mendeteksi lokasi GPS. Pastikan izin lokasi (Location Permission) aktif di browser Anda.');
                        btnGps.innerHTML = '<i class="fa-solid fa-satellite-dish"></i> Cari di Sekitar Saya';
                        btnGps.disabled = false;
                    });
                });
            }

            // Tombol Reset untuk mengembalikan peta ke posisi semula
            if (btnResetGps) {
                btnResetGps.addEventListener('click', function() {
                    if (userMarker) map.removeLayer(userMarker);
                    if (radiusCircle) map.removeLayer(radiusCircle);
                    this.classList.add('hidden');
                    
                    // Kembalikan semua marker seperti semula
                    jalankanFilterPeta('');
                });
            }
            // --- END FITUR RADAR KULINER ---


            // --- TAMBAHAN BARU: KODE UTAMA UNTUK JALANKAN FILTER & SEARCH ---
            function jalankanFilterPeta(kataKunci) {
                const query = kataKunci.toLowerCase().trim();
                let bounds = L.latLngBounds();
                let jumlahDitemukan = 0;

                // Bersihkan semua marker dari klaster terlebih dahulu
                markers.clearLayers();

                // Jika pencarian kosong atau "semua", tampilkan seluruh marker
                if (query === 'semua' || query === '') {
                    daftarPencarian.forEach(item => {
                        markers.addLayer(item.marker);
                        bounds.extend(item.latlng);
                        jumlahDitemukan++;
                    });
                } else {
                    const kataKunciSplit = query.split(',').map(kata => kata.trim()).filter(kata => kata !== '');

                    // 1. Kelompokkan data marker berdasarkan nama tempat (warung)
                    const dataPerTempat = {};
                    
                    daftarPencarian.forEach(item => {
                        // Gunakan koordinat (latlng) sebagai kunci cadangan jika nama_tempat kosong
                        const kunciTempat = item.nama_tempat || item.latlng.toString(); 
                        
                        if (!dataPerTempat[kunciTempat]) {
                            dataPerTempat[kunciTempat] = {
                                markers: [],
                                teksGabungan: ''
                            };
                        }
                        
                        dataPerTempat[kunciTempat].markers.push(item);
                        // Kumpulkan seluruh nama makanan dan deskripsi yang ada di warung ini menjadi satu teks panjang
                        dataPerTempat[kunciTempat].teksGabungan += `${item.nama_makanan} ${item.deskripsi} `;
                    });

                    // 2. Lakukan evaluasi pencarian per warung/tempat
                    for (const tempat in dataPerTempat) {
                        const infoTempat = dataPerTempat[tempat];
                        let tempatCocok = true;

                        // Pastikan SETIAP makanan yang dicari (Kare Rajungan DAN Becek Menthok) 
                        // ada di dalam daftar menu gabungan warung ini
                        kataKunciSplit.forEach(kata => {
                            const adaDiTempat = infoTempat.teksGabungan.includes(kata) || tempat.toLowerCase().includes(kata);
                            
                            // Jika ada satu makanan yang tidak dijual di sini, warung ini gugur
                            if (!adaDiTempat) {
                                tempatCocok = false; 
                            }
                        });

                        // 3. Jika warung ini menjual semua makanan yang dicari, 
                        // tampilkan seluruh marker makanan yang ada di warung tersebut
                        if (tempatCocok) {
                            infoTempat.markers.forEach(item => {
                                markers.addLayer(item.marker);
                                bounds.extend(item.latlng);
                                jumlahDitemukan++;
                            });
                        }
                    }
                }

                // Geser/Zoom peta otomatis jika menemukan hasil pencarian
                if (jumlahDitemukan > 0 && query !== '' && query !== 'semua') {
                    map.fitBounds(bounds, { padding: [50, 50], maxZoom: 16, animate: true });
                } else if (query === 'semua' || query === '') {
                    map.setView([-6.8976, 112.0649], 12, { animate: true }); // Koordinat default Tuban
                }
            }

            // Event Listener untuk input teks ketikan user
            const inputSearch = document.getElementById('input-search-makanan');
            const btnClear = document.getElementById('btn-clear-search');

            if (inputSearch) {
                inputSearch.addEventListener('input', function() {
                    const nilai = this.value;
                    jalankanFilterPeta(nilai);

                    if (nilai.length > 0) btnClear.classList.remove('hidden');
                    else btnClear.classList.add('hidden');
                });
            }

            if (btnClear) {
                btnClear.addEventListener('click', function() {
                    inputSearch.value = '';
                    jalankanFilterPeta('');
                    this.classList.add('hidden');
                    inputSearch.focus();
                });
            }

            // Daftarkan fungsi filter klik ke objek window global (agar onclick="" di HTML bisa memanggilnya)
            window.filterPeta = function(kategori, elemenTombol) {
                if (inputSearch) {
                    inputSearch.value = (kategori === 'semua') ? '' : kategori;
                    if (kategori !== 'semua') btnClear.classList.remove('hidden');
                    else btnClear.classList.add('hidden');
                }

                // Atur gaya visual tombol aktif
                document.querySelectorAll('#jelajahipeta button').forEach(btn => {
                    btn.classList.remove('bg-primary', 'text-darkBg', 'font-bold');
                    btn.classList.add('bg-cardBg/90', 'text-gray-300', 'font-medium');
                });
                elemenTombol.classList.remove('bg-cardBg/90', 'text-gray-300', 'font-medium');
                elemenTombol.classList.add('bg-primary', 'text-darkBg', 'font-bold');

                jalankanFilterPeta(kategori);
            };
            // --- AKHIR KODE TAMBAHAN SEARCH ---


            // 2. Carousel Handler
            const carouselDaftar = document.getElementById("carousel-daftar");
            const btnNextDaftar = document.getElementById("btn-next-daftar");
            const btnPrevDaftar = document.getElementById("btn-prev-daftar");

            if(carouselDaftar && btnNextDaftar && btnPrevDaftar) {
                const scrollAmountDaftar = 272; 

                // Fungsi untuk memperbarui visibilitas tombol
                const updateCarouselButtons = () => {
                    // Cek apakah sudah mentok ke kiri (posisi awal)
                    if (carouselDaftar.scrollLeft <= 0) {
                        btnPrevDaftar.classList.add('opacity-0', 'pointer-events-none');
                    } else {
                        btnPrevDaftar.classList.remove('opacity-0', 'pointer-events-none');
                    }

                    // Cek apakah sudah mentok ke kanan (posisi akhir)
                    // Menggunakan Math.ceil untuk mencegah bug desimal dari resolusi layar
                    if (Math.ceil(carouselDaftar.scrollLeft + carouselDaftar.clientWidth) >= carouselDaftar.scrollWidth) {
                        btnNextDaftar.classList.add('opacity-0', 'pointer-events-none');
                    } else {
                        btnNextDaftar.classList.remove('opacity-0', 'pointer-events-none');
                    }
                };

                // Event saat tombol diklik
                btnNextDaftar.addEventListener("click", () => {
                    carouselDaftar.scrollBy({ left: scrollAmountDaftar, behavior: "smooth" });
                });

                btnPrevDaftar.addEventListener("click", () => {
                    carouselDaftar.scrollBy({ left: -scrollAmountDaftar, behavior: "smooth" });
                });

                // Deteksi saat user melakukan scroll manual (swipe/touchpad)
                carouselDaftar.addEventListener('scroll', updateCarouselButtons);

                // Deteksi jika ukuran layar / jendela browser berubah
                window.addEventListener('resize', updateCarouselButtons);

                // Jalankan fungsi saat halaman pertama kali dimuat 
                // (Gunakan setTimeout ringan agar DOM selesai menghitung lebar layout)
                setTimeout(updateCarouselButtons, 100);
            }

            // Ambil semua elemen slider pada bagian Usulan Warga
            const sliders = document.querySelectorAll('[id^="slider-"]');

            sliders.forEach(slider => {
                const usulanId = slider.id.replace('slider-', '');
                
                // Deklarasi target elemen
                const counterSpan = document.querySelector(`#counter-${usulanId} .current-slide`);
                const btnPrev = document.getElementById(`btn-prev-${usulanId}`);
                const btnNext = document.getElementById(`btn-next-${usulanId}`);

                // Fungsi pusat untuk memperbarui UI (angka & tombol panah)
                const updateSliderUI = () => {
                    const scrollLeft = slider.scrollLeft;
                    const clientWidth = slider.clientWidth;
                    const scrollWidth = slider.scrollWidth;

                    // Update Angka
                    if (counterSpan) {
                        const currentIndex = Math.round(scrollLeft / clientWidth) + 1;
                        counterSpan.textContent = currentIndex;
                    }

                    // Logika Visibilitas Tombol Kiri (Prev)
                    if (btnPrev) {
                        if (scrollLeft <= 0) {
                            btnPrev.classList.add('hidden');
                            btnPrev.classList.remove('flex');
                        } else {
                            btnPrev.classList.remove('hidden');
                            btnPrev.classList.add('flex');
                        }
                    }

                    // Logika Visibilitas Tombol Kanan (Next)
                    if (btnNext) {
                        // Menggunakan Math.ceil untuk mengantisipasi bug desimal piksel
                        if (Math.ceil(scrollLeft + clientWidth) >= scrollWidth) {
                            btnNext.classList.add('hidden');
                            btnNext.classList.remove('flex');
                        } else {
                            btnNext.classList.remove('hidden');
                            btnNext.classList.add('flex');
                        }
                    }
                };

                // Panggil fungsi segera setelah dirender untuk setup awal
                setTimeout(updateSliderUI, 100);

                // Pasang event pendengar setiap kali galeri digeser
                slider.addEventListener('scroll', updateSliderUI);
                
                // (Opsional) Update juga saat resolusi/jendela web diubah ukurannya
                window.addEventListener('resize', updateSliderUI);
            });

            // LOGIKA AUTO-FOCUS DARI URL PARAMETER
            const urlParams = new URLSearchParams(window.location.search);
            const targetLat = urlParams.get('lat');
            const targetLng = urlParams.get('lng');
            const targetNama = urlParams.get('fokus');

            if (targetLat && targetLng) {
                const lat = parseFloat(targetLat);
                const lng = parseFloat(targetLng);

                map.flyTo([lat, lng], 18, {
                    animate: true,
                    duration: 1.5 
                });

                L.popup()
                    .setLatLng([lat, lng])
                    .setContent(`<div class="text-center font-bold text-xs">📍 Lokasi Usulan:<br><span class="text-primary">${targetNama || 'Kuliner Pilihan'}</span></div>`)
                    .openOn(map);
            }

            const sections = document.querySelectorAll("#beranda, #jelajahipeta, #lihatmakanan");
            const navItems = document.querySelectorAll(".nav-item");

            function updateActiveNav() {
                let currentSection = "";

                sections.forEach((section) => {
                    const sectionTop = section.offsetTop - 120; // Offset penyesuaian tinggi navbar
                    if (window.scrollY >= sectionTop) {
                        currentSection = section.getAttribute("id");
                    }
                });

                navItems.forEach((link) => {
                    const href = link.getAttribute("href");
                    
                    // Reset gaya ke kondisi netral
                    link.classList.remove("text-primary", "border-b-2", "border-primary", "pb-1");
                    link.classList.add("text-gray-300");

                    // Terapkan warna aktif jika anchor match dengan seksi aktif
                    if (href === "#" + currentSection) {
                        link.classList.add("text-primary", "border-b-2", "border-primary", "pb-1");
                        link.classList.remove("text-gray-300");
                    }
                });
            }

            window.addEventListener("scroll", updateActiveNav);
            updateActiveNav(); // Jalankan saat halaman pertama kali dimuat
        });

        function toggleDropdown() {
            const dropdown = document.getElementById('profile-dropdown');
            dropdown.classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            const container = document.getElementById('profile-dropdown-container');
            const dropdown = document.getElementById('profile-dropdown');
            
            if (container && !container.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>

    <!-- FOOTER (Tetap responsif, tidak ada perubahan besar) -->
    <footer class="bg-darkBg border-t border-gray-800 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <!-- Branding -->
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 bg-primary rounded flex items-center justify-center text-darkBg font-bold text-sm">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-base leading-tight">SIG KULINER</h4>
                            <p class="text-[9px] text-gray-400">Pemetaan Makanan Tradisional Tuban</p>
                        </div>
                    </div>
                    <p class="text-gray-400 text-xs leading-relaxed mb-4">
                        Aplikasi pemetaan makanan tradisional Tuban berbasis web menggunakan pendekatan Geographic Information System. Dikembangkan untuk memenuhi Penelitian Tugas Akhir / Skripsi.
                    </p>
                    <div class="text-xs text-gray-400 border-l-2 border-primary pl-3 py-1">
                        <p class="font-semibold text-white">Peneliti:</p>
                        <p>Muhammad Choirul Anwar (1412220066)</p>
                        <p>Teknik Informatika / Universitas PGRI Ronggolawe Tuban</p>
                    </div>
                </div>
                
                <!-- Navigasi Aktif (Langsung Mengarah ke Anchor) -->
                <div>
                    <h5 class="text-white font-semibold mb-6">Navigasi Utama</h5>
                    <ul class="space-y-3">
                        <li><a href="#beranda" class="text-gray-400 hover:text-primary text-sm transition">Beranda</a></li>
                        <li><a href="#jelajahipeta" class="text-gray-400 hover:text-primary text-sm transition">Peta</a></li>
                        <li><a href="#lihatmakanan" class="text-gray-400 hover:text-primary text-sm transition">Daftar Makanan</a></li>
                        <li><a href="{{ route('postingmakananindex') }}" class="text-gray-400 hover:text-primary text-sm transition">Usulkan Titik Kuliner</a></li>
                    </ul>
                </div>

                <!-- Informasi Fitur Sistem -->
                <div>
                    <h5 class="text-white font-semibold mb-6">Fitur Utama</h5>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check text-primary text-xs"></i> Spatial Buffer / GPS Radius</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check text-primary text-xs"></i> Clustering Marker Leaflet</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check text-primary text-xs"></i> Filter & Pencarian Peta</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check text-primary text-xs"></i> Partisipasi Masyarakat (Usulan)</li>
                    </ul>
                </div>

                <!-- Kontak Riset / Kampus -->
                <div>
                    <h5 class="text-white font-semibold mb-6">Kontak Riset</h5>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-graduation-cap text-primary mt-1"></i>
                            <span class="text-gray-400 text-sm">UNIROW / Teknik Informatika, Tuban, Jawa Timur</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-primary"></i>
                            <span class="text-gray-400 text-sm">muhammad.choirul.anw@gmail.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-center sm:text-left">
                <p class="text-gray-500 text-xs">&copy; 2026 SIG Kuliner Tuban — Skripsi / Tugas Akhir.</p>
                <!-- Back to top -->
                <a href="#" class="w-8 h-8 rounded-full border border-gray-700 flex items-center justify-center text-gray-400 hover:text-white hover:border-white transition" title="Kembali ke atas">
                    <i class="fa-solid fa-arrow-up text-xs"></i>
                </a>
            </div>
        </div>
    </footer>
</body>
</html>