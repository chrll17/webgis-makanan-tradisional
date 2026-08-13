<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SIG KULINER - Pemetaan Makanan Tradisional Tuban' }}</title>
    
    <!-- Tailwind CSS & Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- untuk menampilkan leaflet --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />

    <!-- MarkerCluster CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.Default.min.css" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#FFB800', // Warna kuning/emas utama
                        primaryHover: '#E6A600',
                        darkBg: '#121212', // Background utama
                        cardBg: '#1E1E1E', // Background kartu
                        darkerBg: '#0A0A0A'
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom scrollbar untuk estetika gelap */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #121212; }
        ::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #555; }

        /* Styling Custom Leaflet untuk Dark Theme */
        .leaflet-popup-content-wrapper, .leaflet-popup-tip {
            background-color: #1E1E1E !important; /* Warna cardBg */
            color: #D1D5DB !important; /* text-gray-300 */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5) !important;
        }
        .leaflet-popup-content-wrapper {
            border: 1px solid #374151 !important; /* border-gray-700 */
            border-radius: 0.75rem !important;
        }
        .leaflet-popup-close-button { color: #FFB800 !important; }
        .leaflet-popup-content b { color: #FFFFFF !important; }

        /* Menyembunyikan scrollbar untuk Chrome Safari dan Opera, CSS untuk menyembunyikan scrollbar pada slider foto */
        .hide-scrollbar::-webkit-scrollbar, .no-scrollbar::-webkit-scrollbar { display: none; }
        
        /* Menyembunyikan scrollbar untuk IE, Edge dan Firefox */
        .hide-scrollbar, .no-scrollbar { 
            -ms-overflow-style: none; /* IE and Edge */
            scrollbar-width: none; /* Firefox */
        }
    </style>
    @stack('styles')
</head>
<body class="bg-darkBg text-gray-300 font-sans antialiased">

    <!-- Navbar Component -->
    <x-navbar />

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer Component -->
    <x-footer />

    <!-- Global Scripts -->
     <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script> {{-- untuk menampilkan marker --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/leaflet.markercluster.js"></script> {{-- untuk menampilkan marker --}}
    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('profile-dropdown');
            if (dropdown) dropdown.classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            const container = document.getElementById('profile-dropdown-container');
            const dropdown = document.getElementById('profile-dropdown');
            if (container && dropdown && !container.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
    
    <!-- Page Specific Scripts -->
    @stack('scripts')
</body>
</html>