<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $detail->makanan->nama_makanan ?? 'Detail Makanan' }} - SIG KULINER TUBAN</title>
    
    <!-- Tailwind CSS & Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FontAwesome & Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />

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
        ::-webkit-scrollbar { width: 8px; height: 6px; }
        ::-webkit-scrollbar-track { background: #121212; }
        ::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #555; }
        
        .leaflet-popup-content-wrapper {
            background-color: #1E1E1E !important;
            color: #D1D5DB !important;
            border: 1px solid #374151 !important;
            border-radius: 0.5rem !important;
        }
        .leaflet-popup-tip { background-color: #1E1E1E !important; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-darkBg text-gray-300 font-sans antialiased min-h-screen flex flex-col">

    <!-- NAVBAR SEDERHANA -->
    <nav class="sticky top-0 z-50 bg-darkBg/90 backdrop-blur-sm border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-4">
            <a href="{{ route('berandaindex') }}" class="flex items-center gap-3 group text-white hover:text-primary transition min-w-0">
                <div class="w-9 h-9 sm:w-10 sm:h-10 bg-gray-800 border border-gray-700 rounded-xl flex items-center justify-center text-primary group-hover:border-primary transition flex-shrink-0">
                    <i class="fa-solid fa-arrow-left text-sm sm:text-base"></i>
                </div>
                <div class="min-w-0">
                    <h1 class="font-bold text-sm sm:text-base leading-tight truncate">Kembali ke Peta</h1>
                    <p class="text-[10px] text-gray-400 hidden sm:block">Eksplorasi Kuliner Tuban</p>
                </div>
            </a>

            <!-- Breadcrumb adaptif untuk mobile -->
            <div class="flex items-center gap-1.5 sm:gap-2 text-xs text-gray-400 min-w-0 flex-shrink">
                <span class="hidden sm:inline">SIG Kuliner</span>
                <i class="fa-solid fa-chevron-right text-[10px] text-gray-600 hidden sm:inline"></i>
                <span class="text-primary font-medium truncate max-w-[120px] sm:max-w-xs">{{ $detail->makanan->nama_makanan }}</span>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow py-6 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @php
                $daftarFoto = [];
                if (!empty($detail->foto)) {
                    if (is_array($detail->foto)) {
                        $daftarFoto = $detail->foto;
                    } elseif (is_string($detail->foto)) {
                        $decoded = json_decode($detail->foto, true);
                        $daftarFoto = is_array($decoded) ? $decoded : [$detail->foto];
                    }
                }
                if (empty($daftarFoto)) {
                    $daftarFoto = ['https://via.placeholder.com/800x500?text=Foto+Tidak+Tersedia'];
                }
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
                
                <!-- KOLOM KIRI: Galeri & Deskripsi -->
                <div class="lg:col-span-2 space-y-6 sm:space-y-8">
                    
                    <!-- GALERI FOTO -->
                    <div class="bg-cardBg border border-gray-800 rounded-2xl overflow-hidden p-3 sm:p-4 shadow-xl">
                        <!-- Foto Utama -->
                        <div class="relative h-60 sm:h-96 w-full rounded-xl overflow-hidden mb-3 sm:mb-4 bg-gray-900">
                            <img id="main-image" 
                                 src="{{ str_starts_with($daftarFoto[0], 'http') ? $daftarFoto[0] : asset('storage/' . $daftarFoto[0]) }}" 
                                 alt="{{ $detail->makanan->nama_makanan }}" 
                                 class="w-full h-full object-cover transition duration-300">
                            <div class="absolute top-3 left-3 sm:top-4 sm:left-4 bg-darkBg/80 backdrop-blur-md border border-gray-700 text-primary px-2.5 py-1 rounded-full text-[11px] sm:text-xs font-semibold flex items-center gap-1.5 shadow">
                                <i class="fa-solid fa-tag text-[10px]"></i> Kuliner Tradisional
                            </div>
                        </div>

                        <!-- Thumbnail -->
                        @if(count($daftarFoto) > 1)
                        <div class="flex gap-2.5 overflow-x-auto pb-1 no-scrollbar">
                            @foreach($daftarFoto as $index => $foto)
                                @php
                                    $urlFoto = str_starts_with($foto, 'http') ? $foto : asset('storage/' . $foto);
                                @endphp
                                <button onclick="changeMainImage('{{ $urlFoto }}', this)" 
                                        class="thumbnail-btn flex-shrink-0 w-16 h-16 sm:w-20 sm:h-20 rounded-lg overflow-hidden border-2 {{ $index === 0 ? 'border-primary' : 'border-transparent opacity-60 hover:opacity-100' }} transition bg-gray-900">
                                    <img src="{{ $urlFoto }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <!-- DESKRIPSI MAKANAN -->
                    <div class="bg-cardBg border border-gray-800 rounded-2xl p-5 sm:p-8 shadow-xl">
                        <h2 class="text-xl sm:text-3xl font-bold text-white mb-2">
                            {{ $detail->makanan->nama_makanan }}
                        </h2>
                        
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-gray-400 mb-6 pb-6 border-b border-gray-800">
                            <span class="flex items-center gap-1.5 text-primary font-medium">
                                <i class="fa-solid fa-store"></i> {{ $detail->lokasi->nama_tempat }}
                            </span>
                            <span class="hidden sm:inline">&bull;</span>
                            <span class="flex items-center gap-1.5">
                                <i class="fa-regular fa-clock"></i> Ditambahkan {{ $detail->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <h3 class="text-xs sm:text-sm font-semibold text-white uppercase tracking-wider mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-align-left text-primary"></i> Tentang Kuliner Ini
                        </h3>
                        <div class="text-gray-300 text-xs sm:text-base leading-relaxed space-y-4 whitespace-pre-line">
                            {{ $detail->deskripsi ?? 'Belum ada informasi deskripsi yang terperinci untuk hidangan kuliner ini.' }}
                        </div>
                    </div>

                    <!-- MENU LAIN DI TEMPAT YANG SAMA -->
                    @if($menuLain->isNotEmpty())
                    <div class="bg-cardBg border border-gray-800 rounded-2xl p-5 sm:p-8 shadow-xl">
                        <h3 class="text-base sm:text-lg font-bold text-white mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-utensils text-primary"></i> Menu Lain di {{ $detail->lokasi->nama_tempat }}
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            @foreach($menuLain as $menu)
                                @php
                                    $fotoMenu = 'https://via.placeholder.com/150?text=No+Image';
                                    if (!empty($menu->foto)) {
                                        $arr = is_array($menu->foto) ? $menu->foto : json_decode($menu->foto, true);
                                        if (!empty($arr) && is_array($arr)) {
                                            $fotoMenu = str_starts_with($arr[0], 'http') ? $arr[0] : asset('storage/' . $arr[0]);
                                        }
                                    }
                                @endphp
                                <a href="{{ route('detailmakanan', $menu->id) }}" class="flex items-center gap-3 p-3 rounded-xl bg-darkBg border border-gray-800 hover:border-primary/50 transition group">
                                    <img src="{{ $fotoMenu }}" alt="{{ $menu->makanan->nama_makanan }}" class="w-14 h-14 sm:w-16 sm:h-16 rounded-lg object-cover bg-gray-800 flex-shrink-0">
                                    <div class="min-w-0 flex-grow">
                                        <h4 class="text-xs sm:text-sm font-semibold text-white group-hover:text-primary transition truncate">
                                            {{ $menu->makanan->nama_makanan }}
                                        </h4>
                                        <p class="text-[10px] sm:text-[11px] text-gray-400 line-clamp-1 mt-0.5">{{ $menu->deskripsi }}</p>
                                    </div>
                                    <i class="fa-solid fa-chevron-right text-xs text-gray-600 group-hover:text-primary pr-1 transition"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>

                <!-- KOLOM KANAN: Lokasi & Peta -->
                <div class="lg:col-span-1">
                    <div class="bg-cardBg border border-gray-800 rounded-2xl p-5 sm:p-6 shadow-xl lg:sticky lg:top-28 space-y-5">
                        
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-white mb-1 flex items-center gap-2">
                                <i class="fa-solid fa-location-dot text-red-500"></i> Lokasi Kuliner
                            </h3>
                            <p class="text-xs sm:text-sm font-semibold text-primary">{{ $detail->lokasi->nama_tempat }}</p>
                        </div>

                        <!-- Alamat -->
                        <div class="bg-darkBg p-3.5 sm:p-4 rounded-xl border border-gray-800/80 space-y-1.5">
                            <p class="text-[10px] sm:text-xs text-gray-400 font-medium uppercase tracking-wider">Alamat Lengkap:</p>
                            <p class="text-xs sm:text-sm text-gray-300 leading-relaxed">
                                {{ $detail->lokasi->alamat ?? 'Alamat detail belum dilengkapi.' }}
                            </p>
                        </div>

                        <!-- Peta Mini -->
                        <div class="space-y-2">
                            <div class="flex flex-wrap justify-between items-center text-xs gap-1">
                                <span class="text-gray-400 font-medium text-[11px] sm:text-xs">Koordinat GPS:</span>
                                <span class="font-mono text-gray-300 text-[10px] sm:text-xs bg-darkBg px-2 py-0.5 rounded border border-gray-800">
                                    {{ $detail->lokasi->latitude }}, {{ $detail->lokasi->longitude }}
                                </span>
                            </div>
                            <div id="map-detail" class="w-full h-48 sm:h-56 rounded-xl border border-gray-700 z-10 overflow-hidden"></div>
                        </div>

                        <!-- Tombol Navigasi Google Maps -->
                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $detail->lokasi->latitude }},{{ $detail->lokasi->longitude }}" 
                           target="_blank" 
                           class="w-full bg-primary hover:bg-primaryHover text-darkBg font-bold py-3 px-4 rounded-xl flex items-center justify-center gap-2 text-xs sm:text-sm shadow-lg transition transform active:scale-[0.98]">
                            <i class="fa-solid fa-diamond-turn-right text-sm sm:text-base"></i> Buka Rute di Google Maps
                        </a>

                        <div class="text-center">
                            <p class="text-[10px] sm:text-[11px] text-gray-500">
                                <i class="fa-solid fa-circle-info mr-1 text-primary"></i> Rute navigasi akurat berdasarkan titik koordinat lokasi.
                            </p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Leaflet JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const lat = {{ $detail->lokasi->latitude ?? -6.8976 }};
            const lng = {{ $detail->lokasi->longitude ?? 112.0649 }};
            const namaTempat = @json($detail->lokasi->nama_tempat);
            const namaMakanan = @json($detail->makanan->nama_makanan);

            const map = L.map('map-detail', {
                zoomControl: false,
                dragging: !L.Browser.mobile
            }).setView([lat, lng], 16);

            L.control.zoom({ position: 'bottomright' }).addTo(map);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const marker = L.marker([lat, lng]).addTo(map);
            marker.bindPopup(`
                <div class="text-center py-1">
                    <b class="text-white block text-xs">${namaTempat}</b>
                    <span class="text-[10px] text-primary">${namaMakanan}</span>
                </div>
            `).openPopup();
        });

        function changeMainImage(url, el) {
            document.getElementById('main-image').src = url;
            
            document.querySelectorAll('.thumbnail-btn').forEach(btn => {
                btn.classList.remove('border-primary');
                btn.classList.add('border-transparent', 'opacity-60');
            });
            el.classList.remove('border-transparent', 'opacity-60');
            el.classList.add('border-primary');
        }
    </script>
</body>
</html>