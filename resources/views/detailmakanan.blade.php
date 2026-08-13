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
        ::-webkit-scrollbar { width: 8px; }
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
    </style>
</head>
<body class="bg-darkBg text-gray-300 font-sans antialiased min-h-screen flex flex-col">

    <!-- NAVBAR SEDERHANA -->
    <nav class="sticky top-0 z-50 bg-darkBg/90 backdrop-blur-sm border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group text-white hover:text-primary transition">
                <div class="w-10 h-10 bg-gray-800 border border-gray-700 rounded-xl flex items-center justify-center text-primary group-hover:border-primary transition">
                    <i class="fa-solid fa-arrow-left"></i>
                </div>
                <div>
                    <h1 class="font-bold text-base leading-tight">Kembali ke Peta</h1>
                    <p class="text-[10px] text-gray-400">Eksplorasi Kuliner Tuban</p>
                </div>
            </a>

            <div class="flex items-center gap-2 text-xs text-gray-400">
                <span>SIG Kuliner</span>
                <i class="fa-solid fa-chevron-right text-[10px] text-gray-600"></i>
                <span class="text-primary font-medium truncate max-w-[150px] sm:max-w-xs">{{ $detail->makanan->nama_makanan }}</span>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @php
                // Logika pemrosesan array foto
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- KOLOM KIRI: Galeri & Deskripsi (2 Kolom) -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- GALERI FOTO -->
                    <div class="bg-cardBg border border-gray-800 rounded-2xl overflow-hidden p-4 shadow-xl">
                        <!-- Foto Utama -->
                        <div class="relative h-72 sm:h-96 w-full rounded-xl overflow-hidden mb-4 bg-gray-900">
                            <img id="main-image" 
                                 src="{{ str_starts_with($daftarFoto[0], 'http') ? $daftarFoto[0] : asset('storage/' . $daftarFoto[0]) }}" 
                                 alt="{{ $detail->makanan->nama_makanan }}" 
                                 class="w-full h-full object-cover transition duration-300">
                            <div class="absolute top-4 left-4 bg-darkBg/80 backdrop-blur-md border border-gray-700 text-primary px-3 py-1 rounded-full text-xs font-semibold flex items-center gap-1.5 shadow">
                                <i class="fa-solid fa-tag text-[10px]"></i> Kuliner Tradisional
                            </div>
                        </div>

                        <!-- Thumbnail (Jika foto lebih dari 1) -->
                        @if(count($daftarFoto) > 1)
                        <div class="flex gap-3 overflow-x-auto pb-2">
                            @foreach($daftarFoto as $index => $foto)
                                @php
                                    $urlFoto = str_starts_with($foto, 'http') ? $foto : asset('storage/' . $foto);
                                @endphp
                                <button onclick="changeMainImage('{{ $urlFoto }}', this)" 
                                        class="thumbnail-btn flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border-2 {{ $index === 0 ? 'border-primary' : 'border-transparent opacity-60 hover:opacity-100' }} transition bg-gray-900">
                                    <img src="{{ $urlFoto }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <!-- DESKRIPSI MAKANAN -->
                    <div class="bg-cardBg border border-gray-800 rounded-2xl p-6 sm:p-8 shadow-xl">
                        <h2 class="text-2xl sm:text-3xl font-bold text-white mb-2">
                            {{ $detail->makanan->nama_makanan }}
                        </h2>
                        <div class="flex items-center gap-4 text-xs text-gray-400 mb-6 pb-6 border-b border-gray-800">
                            <span class="flex items-center gap-1.5 text-primary">
                                <i class="fa-solid fa-store"></i> {{ $detail->lokasi->nama_tempat }}
                            </span>
                            <span>&bull;</span>
                            <span class="flex items-center gap-1.5">
                                <i class="fa-regular fa-clock"></i> Ditambahkan {{ $detail->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-align-left text-primary"></i> Tentang Kuliner Ini
                        </h3>
                        <div class="text-gray-300 text-sm sm:text-base leading-relaxed space-y-4 whitespace-pre-line">
                            {{ $detail->deskripsi ?? 'Belum ada informasi deskripsi yang terperinci untuk hidangan kuliner ini.' }}
                        </div>
                    </div>

                    <!-- MENU LAIN DI TEMPAT YANG SAMA -->
                    @if($menuLain->isNotEmpty())
                    <div class="bg-cardBg border border-gray-800 rounded-2xl p-6 sm:p-8 shadow-xl">
                        <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-utensils text-primary"></i> Menu Lain di {{ $detail->lokasi->nama_tempat }}
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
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
                                    <img src="{{ $fotoMenu }}" alt="{{ $menu->makanan->nama_makanan }}" class="w-16 h-16 rounded-lg object-cover bg-gray-800 flex-shrink-0">
                                    <div class="min-w-0 flex-grow">
                                        <h4 class="text-sm font-semibold text-white group-hover:text-primary transition truncate">
                                            {{ $menu->makanan->nama_makanan }}
                                        </h4>
                                        <p class="text-[11px] text-gray-400 line-clamp-1 mt-0.5">{{ $menu->deskripsi }}</p>
                                    </div>
                                    <i class="fa-solid fa-chevron-right text-xs text-gray-600 group-hover:text-primary pr-2 transition"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>

                <!-- KOLOM KANAN: Lokasi & Peta (1 Kolom - Sticky) -->
                <div class="lg:col-span-1">
                    <div class="bg-cardBg border border-gray-800 rounded-2xl p-6 shadow-xl sticky top-28 space-y-6">
                        
                        <div>
                            <h3 class="text-lg font-bold text-white mb-1 flex items-center gap-2">
                                <i class="fa-solid fa-location-dot text-red-500"></i> Lokasi Kuliner
                            </h3>
                            <p class="text-sm font-semibold text-primary">{{ $detail->lokasi->nama_tempat }}</p>
                        </div>

                        <!-- Alamat -->
                        <div class="bg-darkBg p-4 rounded-xl border border-gray-800/80 space-y-2">
                            <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Alamat Lengkap:</p>
                            <p class="text-xs sm:text-sm text-gray-300 leading-relaxed">
                                {{ $detail->lokasi->alamat ?? 'Alamat detail belum dilengkapi.' }}
                            </p>
                        </div>

                        <!-- Peta Mini -->
                        <div class="space-y-2">
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-gray-400 font-medium">Titik Koordinat GPS:</span>
                                <span class="font-mono text-gray-300">{{ $detail->lokasi->latitude }}, {{ $detail->lokasi->longitude }}</span>
                            </div>
                            <div id="map-detail" class="w-full h-56 rounded-xl border border-gray-700 z-10 overflow-hidden"></div>
                        </div>

                        <!-- Tombol Navigasi Google Maps -->
                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $detail->lokasi->latitude }},{{ $detail->lokasi->longitude }}" 
                           target="_blank" 
                           class="w-full bg-primary hover:bg-primaryHover text-darkBg font-bold py-3.5 px-4 rounded-xl flex items-center justify-center gap-2 shadow-lg transition transform active:scale-[0.98]">
                            <i class="fa-solid fa-diamond-turn-right text-base"></i> Buka Rute di Google Maps
                        </a>

                        <div class="text-center">
                            <p class="text-[11px] text-gray-500">
                                <i class="fa-solid fa-circle-info mr-1 text-primary"></i> Rute navigasi akurat berdasarkan titik koordinat lokal.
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
            // 1. Script Peta Mini
            const lat = {{ $detail->lokasi->latitude ?? -6.8976 }};
            const lng = {{ $detail->lokasi->longitude ?? 112.0649 }};
            const namaTempat = @json($detail->lokasi->nama_tempat);
            const namaMakanan = @json($detail->makanan->nama_makanan);

            const map = L.map('map-detail', {
                zoomControl: false,
                dragging: !L.Browser.mobile // Mencegah peta tergeser tidak sengaja saat di scroll di HP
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

        // 2. Script Ganti Foto Galeri
        function changeMainImage(url, el) {
            document.getElementById('main-image').src = url;
            
            // Atur border aktif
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