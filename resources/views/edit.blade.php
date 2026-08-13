<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Usulan Kuliner - SIG Tuban</title>
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- EXIF.js untuk membaca metadata GPS dari foto -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exif-js/2.3.0/exif.min.js"></script>
    <!-- Google Fonts -->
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
    <style>
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #121212; }
        ::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #555; }
    </style>
</head>
<body class="bg-darkBg text-gray-300 font-sans antialiased pt-20">

    <!-- NAVBAR SIMPLE -->
    <nav class="fixed top-0 w-full z-50 bg-darkBg/90 backdrop-blur-sm border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary rounded flex items-center justify-center text-darkBg font-bold text-xl">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <h1 class="text-white font-bold text-lg leading-tight">SIG KULINER</h1>
                    </div>
                </div>
                <div>
                    <a href="{{ route('postingmakananriwayat') }}" class="text-gray-400 hover:text-white transition flex items-center gap-2 text-sm font-medium border border-gray-700 px-4 py-2 rounded-lg hover:border-gray-500">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN FORM -->
    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            
            @if ($errors->any())
                <div class="bg-red-900/20 border border-red-500 rounded-xl p-4 mb-6">
                    <div class="text-red-500 font-bold mb-2 flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation"></i> Terjadi kesalahan validasi:
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-300 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-8 text-center">
                <h2 class="text-3xl font-bold text-white mb-3">Edit Usulan Kuliner Tradisional</h2>
                <p class="text-gray-400 text-sm">Perbarui informasi atau penempatan lokasi untuk <span class="text-primary font-semibold">{{ $usulan->nama_makanan }}</span>.</p>
            </div>

            <div class="bg-cardBg border border-gray-800 rounded-2xl shadow-2xl overflow-hidden">
                
                <form action="{{ route('postingmakananupdate', $usulan->id) }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-8" id="editForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- BAGIAN 1: INFORMASI UMUM -->
                    <div>
                        <h3 class="text-lg font-bold text-white border-b border-gray-800 pb-2 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-bowl-food text-primary"></i> 1. Informasi Kuliner
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Nama Makanan <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_makanan" placeholder="Contoh: Becek Mentok" required
                                    class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition @error('nama_makanan') border-red-500 @enderror" 
                                    value="{{ old('nama_makanan', $usulan->nama_makanan) }}">
                                @error('nama_makanan')
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Nama Tempat/Warung <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_tempat" placeholder="Contoh: Warung Mak Tun" required
                                    class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition @error('nama_tempat') border-red-500 @enderror" 
                                    value="{{ old('nama_tempat', $usulan->nama_tempat) }}">
                                @error('nama_tempat')
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Deskripsi<span class="text-red-500">*</span></label>
                                <textarea name="deskripsi" rows="3" placeholder="Ceritakan rasa, bahan utama, atau sejarah kuliner ini..." required
                                    class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition resize-none @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $usulan->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 2: FOTO DOKUMENTASI -->
                    <div>
                        <h3 class="text-lg font-bold text-white border-b border-gray-800 pb-2 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-camera text-primary"></i> 2. Foto Dokumentasi & Koordinat
                        </h3>
                        <div>
                            @php
                                $fotoExisting = old('existing_photos', is_string($usulan->foto) && str_starts_with($usulan->foto, '[') 
                                                ? json_decode($usulan->foto, true) 
                                                : (is_array($usulan->foto) ? $usulan->foto : (empty($usulan->foto) ? [] : [$usulan->foto])));
                            @endphp

                            <!-- AREA FOTO SAAT INI (BISA DIHAPUS PER ITEM) -->
                            <div class="mb-6 bg-darkerBg p-4 rounded-xl border border-gray-800">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-3 flex justify-between items-center">
                                    <span><i class="fa-solid fa-images text-primary mr-1"></i> Foto Saat Ini (Tersimpan):</span>
                                    <span class="text-[11px] text-gray-500 font-normal">Arahkan kursor & klik tombol hapus jika ingin membuang foto</span>
                                </label>
                                
                                <div id="existingPhotosContainer" class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                    @forelse($fotoExisting as $foto)
                                        <div class="relative rounded-lg overflow-hidden border border-gray-700 aspect-video bg-gray-800 group existing-photo-card transition-all duration-300">
                                            <img src="{{ asset('storage/' . $foto) }}" class="w-full h-full object-cover" alt="Foto kuliner">
                                            
                                            <!-- Tombol Hapus: Menyimpan path foto di atribut data-photo-path -->
                                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                                <button type="button" 
                                                        data-photo-path="{{ $foto }}" 
                                                        onclick="deleteOldPhoto(this)" 
                                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition shadow transform active:scale-95 cursor-pointer">
                                                    <i class="fa-solid fa-trash-can"></i> Hapus Foto Ini
                                                </button>
                                            </div>
                                            <span class="absolute top-1 left-1 bg-black/70 text-gray-300 text-[10px] px-1.5 py-0.5 rounded backdrop-blur-sm">Tersimpan</span>
                                        </div>
                                    @empty
                                        <p id="emptyOldPhotosMsg" class="col-span-full text-center text-xs text-gray-500 py-4 italic">Semua foto lama telah dihapus atau belum ada foto tersimpan.</p>
                                    @endforelse
                                </div>
                                <p id="emptyOldPhotosMsgHidden" class="hidden text-center text-xs text-gray-500 py-4 italic">Semua foto lama telah dihapus. Pastikan mengunggah foto baru.</p>
                            </div>

                            <div class="bg-blue-900/20 border border-blue-900/50 rounded-lg p-3 text-sm text-blue-300 flex items-start gap-3 mb-4">
                                <i class="fa-solid fa-circle-info mt-0.5"></i>
                                <p><strong>Info Foto:</strong> Foto yang tidak Anda hapus di atas akan <strong>tetap dipertahankan</strong>. Jika Anda mengunggah foto baru di bawah ini, foto tersebut akan <strong>ditambahkan</strong> ke daftar foto saat ini.</p>
                            </div>

                            <!-- INPUT UNGGAH FOTO BARU -->
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Unggah Foto Tambahan / Baru (Opsional)</label>
                            
                            <div class="border-2 border-dashed border-gray-700 hover:border-primary/50 rounded-xl p-8 text-center cursor-pointer bg-darkBg transition group relative">
                                <input type="file" name="foto[]" id="fileUpload" multiple accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                
                                <i class="fa-solid fa-cloud-arrow-up text-gray-600 group-hover:text-primary text-4xl mb-3 block transition"></i>
                                <span class="text-sm text-gray-300 block font-medium mb-1">Klik atau seret foto baru ke area ini untuk menambahkan</span>
                                <span class="text-xs text-gray-500 block">Format didukung: JPG, JPEG, PNG (Maks. 2MB per file)</span>
                                
                                <!-- Preview Gambar Baru -->
                                <div id="fileList" class="mt-4 text-xs text-primary font-medium hidden flex-col gap-1 relative z-10"></div>
                            </div>
                            @error('foto')
                                <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                            @enderror
                            @error('foto.*')
                                <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- BAGIAN 3: LOKASI & KOORDINAT -->
                    <div>
                        <h3 class="text-lg font-bold text-white border-b border-gray-800 pb-2 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-location-dot text-primary"></i> 3. Koordinat & Alamat
                        </h3>
                        
                        <div class="space-y-4">
                            <!-- Notifikasi Status GPS -->
                            <div id="gpsStatus" class="hidden rounded-lg p-3 text-sm flex items-center gap-3 font-medium transition-all"></div>

                            <!-- Dropdown Pilihan GPS (Muncul jika foto baru memiliki GPS) -->
                            <div id="gpsSelectorContainer" class="hidden bg-darkerBg border border-gray-800 p-4 rounded-xl space-y-2">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-primary">
                                    <i class="fa-solid fa-list-ul mr-1"></i> Pilih Sumber Koordinat Lokasi:
                                </label>
                                <select id="gpsSelector" class="w-full bg-darkBg border border-gray-700 rounded-lg px-3 py-2.5 text-sm text-white focus:outline-none focus:border-primary cursor-pointer">
                                </select>
                                <p class="text-[11px] text-gray-500">Foto baru yang diunggah memiliki titik GPS. Anda bebas memilih untuk menggunakan koordinat baru atau <strong>tetap menggunakan lokasi saat ini / dari foto lama</strong>.</p>
                            </div>

                            <!-- Input Latitude & Longitude -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Latitude <span class="text-red-500">*</span></label>
                                    <input type="text" id="latitude" name="latitude" placeholder="Contoh: -6.894321" required
                                        class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition @error('latitude') border-red-500 @enderror" 
                                        value="{{ old('latitude', $usulan->latitude) }}">
                                    @error('latitude')
                                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Longitude <span class="text-red-500">*</span></label>
                                    <input type="text" id="longitude" name="longitude" placeholder="Contoh: 112.056789" required
                                        class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition @error('longitude') border-red-500 @enderror" 
                                        value="{{ old('longitude', $usulan->longitude) }}">
                                    @error('longitude')
                                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="pt-2">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
                                <textarea name="alamat" rows="2" placeholder="Contoh: Jl. Veteran No. 12, Kec. Semanding, Kab. Tuban" required
                                    class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition resize-none @error('alamat') border-red-500 @enderror">{{ old('alamat', $usulan->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SUBMIT BUTTON -->
                    <div class="pt-6 border-t border-gray-800 flex flex-col sm:flex-row gap-4">
                        <button type="submit" class="flex-1 bg-primary hover:bg-primaryHover text-darkBg font-bold text-lg py-4 rounded-xl transition shadow-[0_0_15px_rgba(255,184,0,0.3)] flex items-center justify-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('berandaindex') }}" class="sm:w-36 bg-gray-800 hover:bg-gray-700 text-white font-semibold text-center py-4 rounded-xl transition flex items-center justify-center">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </section>

    <!-- SCRIPT EXIF & PENGELOLAAN FOTO -->
    <script>
        function deleteOldPhoto(button) {
            const card = button.closest('.existing-photo-card');
            const photoPath = button.getAttribute('data-photo-path');
            const form = document.getElementById('editForm');
            
            // 1. Buat input hidden untuk dikirim ke $request->foto_dihapus di Controller
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'foto_dihapus[]';
            hiddenInput.value = photoPath;
            form.appendChild(hiddenInput);

            // 2. Efek animasi animasi penghapusan kartu dari UI
            card.style.opacity = '0';
            card.style.transform = 'scale(0.8)';
            
            setTimeout(() => {
                card.remove();
                
                // Cek jika semua foto lama sudah habis dihapus user
                const container = document.getElementById('existingPhotosContainer');
                const remainingCards = container.getElementsByClassName('existing-photo-card');
                if (remainingCards.length === 0) {
                    document.getElementById('emptyOldPhotosMsgHidden').classList.remove('hidden');
                }
            }, 300);
        }

        document.addEventListener('DOMContentLoaded', function () {
            const fileUpload = document.getElementById('fileUpload');
            const fileList = document.getElementById('fileList');
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            const gpsStatus = document.getElementById('gpsStatus');
            const gpsSelectorContainer = document.getElementById('gpsSelectorContainer');
            const gpsSelector = document.getElementById('gpsSelector');

            // 1. Simpan koordinat awal (dari database / foto lama) saat halaman pertama kali dimuat
            const savedLat = latInput.value;
            const savedLng = lngInput.value;

            function convertDMSToDD(degrees, minutes, seconds, direction) {
                let dd = degrees + (minutes / 60) + (seconds / (60 * 60));
                if (direction === "S" || direction === "W") {
                    dd = dd * -1;
                }
                return dd;
            }

            function extractGPSFromFile(file) {
                return new Promise((resolve) => {
                    EXIF.getData(file, function() {
                        const lat = EXIF.getTag(this, "GPSLatitude");
                        const latRef = EXIF.getTag(this, "GPSLatitudeRef");
                        const lng = EXIF.getTag(this, "GPSLongitude");
                        const lngRef = EXIF.getTag(this, "GPSLongitudeRef");

                        if (lat && lng && latRef && lngRef) {
                            const latDecimal = convertDMSToDD(lat[0], lat[1], lat[2], latRef);
                            const lngDecimal = convertDMSToDD(lng[0], lng[1], lng[2], lngRef);
                            resolve({
                                fileName: file.name,
                                lat: latDecimal.toFixed(6),
                                lng: lngDecimal.toFixed(6)
                            });
                        } else {
                            resolve(null);
                        }
                    });
                });
            }

            fileUpload.addEventListener('change', async function() {
                fileList.innerHTML = '';
                gpsStatus.className = 'hidden rounded-lg p-3 text-sm flex items-center gap-3 font-medium transition-all';
                gpsSelectorContainer.classList.add('hidden');
                gpsSelector.innerHTML = '';
                
                if (this.files && this.files.length > 0) {
                    fileList.classList.remove('hidden', 'flex-col');
                    fileList.classList.add('grid', 'grid-cols-2', 'sm:grid-cols-3', 'gap-3', 'mt-4', 'w-full');
                    
                    const maxFiles = 5;
                    const fileCount = Math.min(this.files.length, maxFiles);
                    const filesArray = Array.from(this.files).slice(0, fileCount);

                    // PROSES PEMINDAIAN GPS DARI FOTO BARU
                    const results = await Promise.all(filesArray.map(file => extractGPSFromFile(file)));
                    const validGpsList = results.filter(item => item !== null);

                    const uniqueGpsList = [];
                    const seenCoords = new Set();
                    validGpsList.forEach(item => {
                        const coordKey = `${item.lat},${item.lng}`;
                        if (!seenCoords.has(coordKey)) {
                            seenCoords.add(coordKey);
                            uniqueGpsList.push(item);
                        }
                    });

                    // 2. LOGIKA PEMILIHAN KOORDINAT (LAMA VS BARU)
                    if (uniqueGpsList.length === 0) {
                        // Jika foto baru tidak punya GPS -> Tetap gunakan lokasi lama/saat ini
                        latInput.value = savedLat;
                        lngInput.value = savedLng;
                        
                        gpsStatus.classList.remove('hidden');
                        gpsStatus.classList.add('bg-yellow-900/20', 'border', 'border-yellow-800', 'text-yellow-400');
                        gpsStatus.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-lg shrink-0"></i> <span>GPS tidak ditemukan pada foto baru. Menggunakan koordinat lokasi saat ini.</span>';
                    } 
                    else {
                        // Jika foto baru punya GPS -> Munculkan Dropdown dengan opsi Lokasi Lama & Lokasi Baru
                        gpsSelector.innerHTML = ''; // bersihkan opsi

                        // OPSI 1: LOKASI SAAT INI / DARI FOTO LAMA (Dipertahankan di index 0)
                        const optExisting = document.createElement('option');
                        optExisting.value = "existing";
                        optExisting.textContent = `📍 Lokasi Saat Ini / Foto Lama (Lat: ${savedLat}, Lng: ${savedLng})`;
                        optExisting.dataset.lat = savedLat;
                        optExisting.dataset.lng = savedLng;
                        gpsSelector.appendChild(optExisting);

                        // OPSI 2..N: LOKASI DARI FOTO BARU
                        uniqueGpsList.forEach((data, index) => {
                            const option = document.createElement('option');
                            option.value = `new_${index}`;
                            option.textContent = `🆕 Foto Baru: ${data.fileName} (Lat: ${data.lat}, Lng: ${data.lng})`;
                            option.dataset.lat = data.lat;
                            option.dataset.lng = data.lng;
                            gpsSelector.appendChild(option);
                        });

                        // Tampilkan kontainer selector
                        gpsSelectorContainer.classList.remove('hidden');
                        
                        // Default secara otomatis memilih koordinat foto baru pertama (Index 1) agar user tahu GPS baru terdeteksi
                        // User bisa mengklik dropdown dan memilih Index 0 jika ingin kembali ke koordinat lama
                        gpsSelector.selectedIndex = 1; 
                        latInput.value = uniqueGpsList[0].lat;
                        lngInput.value = uniqueGpsList[0].lng;

                        gpsStatus.classList.remove('hidden');
                        gpsStatus.classList.add('bg-blue-900/20', 'border', 'border-blue-800', 'text-blue-300');
                        gpsStatus.innerHTML = '<i class="fa-solid fa-layer-group text-lg shrink-0"></i> <span>Terdeteksi koordinat dari foto baru. Gunakan dropdown di bawah jika Anda ingin <strong>tetap memakai lokasi saat ini / lama</strong>.</span>';
                    }

                    // PREVIEW THUMBNAIL FOTO BARU
                    filesArray.forEach(file => {
                        if (!file.type.startsWith('image/')) return;

                        const objectUrl = URL.createObjectURL(file);
                        const imgContainer = document.createElement('div');
                        imgContainer.className = "relative rounded-lg overflow-hidden border border-primary/50 aspect-video bg-gray-800";
                        
                        const img = document.createElement('img');
                        img.src = objectUrl;
                        img.className = "w-full h-full object-cover";
                        
                        const badge = document.createElement('span');
                        badge.className = "absolute top-1 right-1 bg-primary text-darkBg text-[10px] font-bold px-1.5 py-0.5 rounded shadow";
                        badge.innerText = "+ Baru";

                        imgContainer.appendChild(img);
                        imgContainer.appendChild(badge);
                        fileList.appendChild(imgContainer);
                        
                        img.onload = function() {
                            URL.revokeObjectURL(img.src);
                        }
                    });
                } else {
                    fileList.classList.add('hidden');
                    fileList.classList.remove('grid', 'grid-cols-2', 'sm:grid-cols-3');
                    // Jika user membatalkan pilih foto baru -> kembalikan ke koordinat lama
                    latInput.value = savedLat;
                    lngInput.value = savedLng;
                }
            });

            // Update nilai input saat user memilih dari dropdown
            gpsSelector.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                latInput.value = selectedOption.dataset.lat;
                lngInput.value = selectedOption.dataset.lng;
            });
        });
    </script>
</body>
</html>