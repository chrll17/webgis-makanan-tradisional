<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Usulan Saya - SIG Tuban</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
</head>
<body class="bg-darkBg text-gray-300 font-sans antialiased pt-20">

    <nav class="fixed top-0 w-full z-50 bg-darkBg/90 backdrop-blur-sm border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="/" class="flex-shrink-0 flex items-center gap-3 cursor-pointer">
                    <div class="w-10 h-10 bg-primary rounded flex items-center justify-center text-darkBg font-bold text-xl">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <h1 class="text-white font-bold text-lg leading-tight">SIG KULINER</h1>
                        <p class="text-[10px] text-gray-400">Pemetaan Makanan Tradisional Tuban</p>
                    </div>
                </a>

                <div class="flex items-center gap-4">
                    <a href="{{ route('berandaindex') }}" class="text-sm text-gray-400 hover:text-white transition flex items-center gap-2">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 border-b border-gray-800 pb-6">
            <div>
                <h2 class="text-2xl lg:text-3xl font-bold text-white flex items-center gap-3">
                    <i class="fa-solid fa-clock-rotate-left text-primary"></i> Riwayat Usulan Saya
                </h2>
                <p class="text-sm text-gray-400 mt-1">Pantau status validasi dan perbaiki data kuliner yang pernah Anda ajukan.</p>
            </div>
            
            <a href="{{ route('postingmakananindex') }}" class="bg-primary hover:bg-primaryHover text-darkBg font-bold px-5 py-2.5 rounded-xl text-sm transition shadow-lg inline-flex items-center justify-center gap-2 shrink-0">
                <i class="fa-solid fa-plus"></i> Usulkan Kuliner Baru
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-900/30 border border-green-800 text-green-300 px-4 py-3 rounded-xl mb-6 flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-lg"></i>
                <span class="text-sm">{{ session('success') }}</span>
            </div>
        @endif

        <div class="space-y-6">
            @forelse($usulanSaya as $item)
                <div class="bg-cardBg border {{ $item->status === 'rejected' ? 'border-red-900/50' : 'border-gray-800' }} rounded-2xl p-6 shadow-md hover:border-gray-700 transition relative overflow-hidden">
                    
                    <div class="absolute left-0 top-0 bottom-0 w-1.5 
                        @if($item->status === 'approved') bg-green-500
                        @elseif($item->status === 'rejected') bg-red-500
                        @else bg-yellow-500 @endif">
                    </div>

                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-4">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs text-gray-400"><i class="fa-regular fa-calendar mr-1"></i> {{ $item->created_at->format('d M Y, H:i') }}</span>
                                <span class="text-gray-600">&bull;</span>
                                <span class="text-xs text-gray-400">{{ $item->created_at->diffForHumans() }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-white">{{ $item->nama_makanan }}</h3>
                            <p class="text-sm text-primary font-medium"><i class="fa-solid fa-store mr-1.5"></i>{{ $item->nama_tempat }}</p>
                        </div>

                        <div class="flex items-center gap-2 self-start lg:self-auto">
                            @if($item->status === 'approved')
                                <span class="bg-green-900/30 text-green-400 text-xs font-bold px-3 py-1.5 rounded-lg border border-green-800/60 flex items-center gap-1.5">
                                    <i class="fa-solid fa-check-circle"></i> Berhasil Diterbitkan
                                </span>
                            @elseif($item->status === 'rejected')
                                <span class="bg-red-900/30 text-red-400 text-xs font-bold px-3 py-1.5 rounded-lg border border-red-800/60 flex items-center gap-1.5">
                                    <i class="fa-solid fa-circle-xmark"></i> Perlu Perbaikan
                                </span>
                            @else
                                <span class="bg-yellow-900/30 text-yellow-400 text-xs font-bold px-3 py-1.5 rounded-lg border border-yellow-800/60 flex items-center gap-1.5">
                                    <i class="fa-solid fa-clock"></i> Sedang Ditinjau Admin
                                </span>
                            @endif
                        </div>
                    </div>

                    <p class="text-sm text-gray-300 line-clamp-2 mb-4 bg-darkBg/50 p-3 rounded-xl border border-gray-800/60">
                        <span class="text-gray-500 block text-xs mb-1"><i class="fa-solid fa-location-dot text-red-500 mr-1"></i> Alamat: {{ $item->alamat }}</span>
                        {{ $item->deskripsi }}
                    </p>

                    @if($item->status === 'rejected' && ($item->catatan_validasi || $item->alasan_penolakan))
                        <div class="bg-red-950/40 border border-red-800/80 rounded-xl p-4 mb-4">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-triangle-exclamation text-red-400 text-lg mt-0.5 shrink-0"></i>
                                <div>
                                    <h4 class="text-xs font-bold text-red-300 uppercase tracking-wider">Alasan Penolakan / Catatan Admin:</h4>
                                    <p class="text-sm text-red-200 mt-1 italic">
                                        "{{ $item->catatan_validasi ?? $item->alasan_penolakan }}"
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-t border-gray-800 pt-4 mt-2">
                        <div class="text-xs text-gray-500 flex items-center gap-2">
                            <i class="fa-solid fa-map-pin"></i> Koordinat: {{ $item->latitude }}, {{ $item->longitude }}
                        </div>

                        <!-- GRUP UTAMA TOMBOL AKSI -->
                        <div class="flex items-center gap-2 self-end sm:self-auto">
                            @if(in_array($item->status, ['rejected', 'pending']))
                                <a href="{{ route('postingmakananedit', $item->id) }}" class="bg-gray-800 hover:bg-gray-700 hover:text-primary text-white border border-gray-700 px-4 py-2 rounded-xl text-xs font-semibold transition flex items-center gap-2 shadow-sm">
                                    <i class="fa-solid fa-pen-to-square text-primary"></i> Perbaiki Data
                                </a>
                            @elseif($item->status === 'approved')
                                {{-- Mengirimkan koordinat dan nama makanan sebagai parameter URL --}}
                                <a href="{{ route('berandaindex', ['lat' => $item->latitude, 'lng' => $item->longitude, 'fokus' => $item->nama_makanan]) }}" 
                                class="bg-green-950/40 hover:bg-green-900/50 text-green-400 border border-green-800/60 px-4 py-2 rounded-xl text-xs font-semibold transition flex items-center gap-2">
                                    <i class="fa-solid fa-map"></i> Lihat di Peta
                                </a>
                            @endif

                            <!-- TOMBOL HAPUS BARU DENGAN CO-ROUTING AMAN -->
                            <form action="{{ route('postingmakanandestroy', $item->id) }}" method="POST" 
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus usulan untuk \'{{ $item->nama_makanan }}\'? Semua data berkas beserta gambar akan terhapus selamanya dari sistem.');" 
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-950/40 hover:bg-red-900/40 text-red-400 border border-red-900/60 hover:border-red-700 px-4 py-2 rounded-xl text-xs font-semibold transition flex items-center gap-2 shadow-sm cursor-pointer">
                                    <i class="fa-solid fa-trash-can text-red-500"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            @empty
                <div class="text-center py-16 bg-cardBg border border-gray-800 rounded-2xl p-6">
                    <div class="w-16 h-16 bg-gray-800/60 text-gray-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl border border-gray-700">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-1">Belum Ada Riwayat Usulan</h3>
                    <p class="text-sm text-gray-400 max-w-md mx-auto mb-6">
                        Anda belum pernah mengusulkan data kuliner tradisional Tuban. Mulai berkontribusi untuk melestarikan kuliner daerah!
                    </p>
                    <a href="{{ route('postingmakananindex') }}" class="bg-primary hover:bg-primaryHover text-darkBg font-bold px-6 py-3 rounded-xl text-sm inline-flex items-center gap-2 transition shadow-lg">
                        <i class="fa-solid fa-plus"></i> Buat Usulan Pertama
                    </a>
                </div>
            @endforelse
        </div>
    </main>

</body>
</html>