<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Usulan Kuliner - SIG Tuban</title>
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
                    <!-- Tombol Kembali ke Beranda -->
                    <a href="{{ route('berandaindex') }}" class="text-gray-400 hover:text-white transition flex items-center gap-2 text-sm font-medium border border-gray-700 px-4 py-2 rounded-lg hover:border-gray-500">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN FORM -->
    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            
            <div class="mb-8 text-center">
                <h2 class="text-3xl font-bold text-white mb-3">Usulkan Kuliner Tradisional</h2>
                <p class="text-gray-400 text-sm">Bagikan lokasi kuliner tersembunyi yang Anda temukan agar masuk ke dalam Peta SIG Tuban.</p>
            </div>

            <div class="bg-cardBg border border-gray-800 rounded-2xl shadow-2xl overflow-hidden">
                
                <form action="{{ route('postingmakananstore') }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-8">
                    @csrf
                    
                    <!-- BAGIAN 1: INFORMASI UMUM -->
                    <div>
                        <h3 class="text-lg font-bold text-white border-b border-gray-800 pb-2 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-bowl-food text-primary"></i> 1. Informasi Kuliner
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Makanan -->
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Nama Makanan <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_makanan" placeholder="Contoh: Becek Mentok" 
                                    class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition @error('nama_makanan') is-invalid @enderror" value="{{ old('nama_makanan') }}">

                                @error('nama_makanan')
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Nama Tempat -->
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Nama Tempat/Warung <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_tempat" placeholder="Contoh: Warung Mak Tun" required
                                    class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition @error('nama_tempat') is-invalid @enderror" value="{{ old('nama_tempat') }}">

                                @error('nama_tempat')
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Deskripsi (Full Width) -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Deskripsi<span class="text-red-500">*</span></label>
                                <textarea name="deskripsi" rows="3" placeholder="Ceritakan rasa, bahan utama, atau sejarah kuliner ini..." required
                                    class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition resize-none @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>

                                @error('deskripsi')
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 2: FOTO DOKUMENTASI (SUMBER KOORDINAT) -->
                    <div>
                        <h3 class="text-lg font-bold text-white border-b border-gray-800 pb-2 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-camera text-primary"></i> 2. Foto Dokumentasi (Sumber Koordinat)
                        </h3>
                        <div>
                            <div class="bg-blue-900/20 border border-blue-900/50 rounded-lg p-3 text-sm text-blue-300 flex items-start gap-3 mb-4">
                                <i class="fa-solid fa-circle-info mt-0.5"></i>
                                <p>Unggah foto yang diambil langsung dari kamera HP Anda. Sistem akan memindai foto untuk mengisi koordinat secara otomatis, namun Anda **tetap bisa mengedit koordinat secara manual** setelahnya.</p>
                            </div>

                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Unggah Foto (Bisa Lebih Dari 1) <span class="text-red-500">*</span></label>
                            
                            <div class="border-2 border-dashed border-gray-700 hover:border-primary/50 rounded-xl p-8 text-center cursor-pointer bg-darkBg transition group relative">
                                <input type="file" name="foto[]" id="fileUpload" multiple accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required>
                                
                                <i class="fa-solid fa-images text-gray-600 group-hover:text-primary text-4xl mb-3 block transition"></i>
                                <span class="text-sm text-gray-300 block font-medium mb-1">Klik atau seret file foto ke area ini</span>
                                <span class="text-xs text-gray-500 block">Format didukung: JPG, JPEG, PNG (Maks. 5 file)</span>
                                
                                <!-- Preview Gambar -->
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

                            <!-- Dropdown Pilihan GPS (Muncul jika ada > 1 koordinat berbeda) -->
                            <div id="gpsSelectorContainer" class="hidden bg-darkerBg border border-gray-800 p-4 rounded-xl space-y-2">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-primary">
                                    <i class="fa-solid fa-list-ul mr-1"></i> Pilih Sumber Koordinat:
                                </label>
                                <select id="gpsSelector" class="w-full bg-darkBg border border-gray-700 rounded-lg px-3 py-2.5 text-sm text-white focus:outline-none focus:border-primary cursor-pointer">
                                    <!-- Opsi diisi otomatis via JavaScript -->
                                </select>
                                <p class="text-[11px] text-gray-500">Foto yang berbeda memiliki titik koordinat yang berbeda. Pilih salah satu, lalu Anda tetap bisa menyunting nilainya secara manual jika kurang tepat.</p>
                            </div>

                            <!-- Input Koordinat (Kini BISA DIEDIT / Tidak Readonly) -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Latitude <span class="text-red-500">*</span></label>
                                    <input type="text" id="latitude" name="latitude" placeholder="Otomatis dari foto / Ketik manual..." required
                                        class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition" value="{{ old('latitude') }}">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Longitude <span class="text-red-500">*</span></label>
                                    <input type="text" id="longitude" name="longitude" placeholder="Otomatis dari foto / Ketik manual..." required
                                        class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition" value="{{ old('longitude') }}">
                                </div>
                            </div>
                            <p class="text-[11px] text-gray-500 -mt-2"><i class="fa-solid fa-pen text-primary/70 mr-1"></i> Nilai koordinat di atas dapat Anda ubah atau sesuaikan secara manual jika posisi dari foto kurang akurat.</p>

                            <!-- Alamat Lengkap -->
                            <div class="pt-2">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
                                <textarea name="alamat" rows="2" placeholder="Contoh: Jl. Veteran No. 12, Kec. Semanding, Kab. Tuban" required
                                    class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 focus:outline-none transition resize-none @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>

                                @error('alamat')
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SUBMIT BUTTON -->
                    <div class="pt-6 border-t border-gray-800">
                        <button type="submit" class="w-full bg-primary hover:bg-primaryHover text-darkBg font-bold text-lg py-4 rounded-xl transition shadow-[0_0_15px_rgba(255,184,0,0.3)] flex items-center justify-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i> Kirim Usulan Kuliner
                        </button>
                        <p class="text-center text-xs text-gray-500 mt-4">
                            Dengan mengirimkan usulan ini, Anda setuju bahwa data akan ditinjau oleh admin sebelum ditampilkan di peta publik.
                        </p>
                    </div>

                </form>
            </div>
        </div>
    </section>

    <!-- SCRIPT EKSTRAKSI EXIF GPS MULTI-FOTO & FILE PREVIEW -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileUpload = document.getElementById('fileUpload');
            const fileList = document.getElementById('fileList');
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            const gpsStatus = document.getElementById('gpsStatus');
            const gpsSelectorContainer = document.getElementById('gpsSelectorContainer');
            const gpsSelector = document.getElementById('gpsSelector');

            // Fungsi konversi DMS (Degrees, Minutes, Seconds) ke Decimal Degrees
            function convertDMSToDD(degrees, minutes, seconds, direction) {
                let dd = degrees + (minutes / 60) + (seconds / (60 * 60));
                if (direction === "S" || direction === "W") {
                    dd = dd * -1;
                }
                return dd;
            }

            // Fungsi pembungkus Promise untuk membaca GPS dari 1 file foto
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

            // Event listener saat file foto dipilih/diubah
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

                    // 1. PROSES PEMINDAIAN GPS DARI SEMUA FOTO SECARA SERENTAK
                    const results = await Promise.all(filesArray.map(file => extractGPSFromFile(file)));
                    
                    // Saring hanya foto yang menghasilkan koordinat valid
                    const validGpsList = results.filter(item => item !== null);

                    // Saring duplikasi koordinat (jika user mengunggah foto buram/beruntun di titik yang sama persis)
                    const uniqueGpsList = [];
                    const seenCoords = new Set();
                    validGpsList.forEach(item => {
                        const coordKey = `${item.lat},${item.lng}`;
                        if (!seenCoords.has(coordKey)) {
                            seenCoords.add(coordKey);
                            uniqueGpsList.push(item);
                        }
                    });

                    // --- KONDISI 1: TIDAK ADA GPS SAMA SEKALI ---
                    if (uniqueGpsList.length === 0) {
                        latInput.value = '';
                        lngInput.value = '';
                        
                        gpsStatus.classList.remove('hidden');
                        gpsStatus.classList.add('bg-yellow-900/20', 'border', 'border-yellow-800', 'text-yellow-400');
                        gpsStatus.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-lg shrink-0"></i> <span>GPS tidak ditemukan pada foto, silakan isi koordinat secara manual.</span>';
                    } 
                    // --- KONDISI 2: HANYA 1 KOORDINAT YANG DITEMUKAN ---
                    else if (uniqueGpsList.length === 1) {
                        const data = uniqueGpsList[0];
                        latInput.value = data.lat;
                        lngInput.value = data.lng;
                        
                        gpsStatus.classList.remove('hidden');
                        gpsStatus.classList.add('bg-green-900/20', 'border', 'border-green-800', 'text-green-400');
                        gpsStatus.innerHTML = `<i class="fa-solid fa-check-circle text-lg shrink-0"></i> <span>Koordinat otomatis terisi dari foto (${data.fileName}). Anda tetap bisa mengeditnya secara manual jika diperlukan.</span>`;
                    } 
                    // --- KONDISI 3: ADA 2 ATAU LEBIH KOORDINAT BERBEDA ---
                    else {
                        // Isi opsi dropdown
                        uniqueGpsList.forEach((data, index) => {
                            const option = document.createElement('option');
                            option.value = index;
                            option.textContent = `${data.fileName} (Lat: ${data.lat}, Lng: ${data.lng})`;
                            option.dataset.lat = data.lat;
                            option.dataset.lng = data.lng;
                            gpsSelector.appendChild(option);
                        });

                        // Set default ke opsi pertama
                        latInput.value = uniqueGpsList[0].lat;
                        lngInput.value = uniqueGpsList[0].lng;

                        // Tampilkan Dropdown & Notifikasi Info
                        gpsSelectorContainer.classList.remove('hidden');
                        gpsStatus.classList.remove('hidden');
                        gpsStatus.classList.add('bg-blue-900/20', 'border', 'border-blue-800', 'text-blue-300');
                        gpsStatus.innerHTML = '<i class="fa-solid fa-layer-group text-lg shrink-0"></i> <span>Terdeteksi beberapa lokasi berbeda dari foto yang diunggah. Pilih salah satu, atau sesuaikan nilainya secara manual.</span>';
                    }

                    // 2. PROSES PREVIEW THUMBNAIL FOTO
                    filesArray.forEach(file => {
                        if (!file.type.startsWith('image/')) return;

                        const objectUrl = URL.createObjectURL(file);
                        const imgContainer = document.createElement('div');
                        imgContainer.className = "relative rounded-lg overflow-hidden border border-gray-700 aspect-video bg-gray-800";
                        
                        const img = document.createElement('img');
                        img.src = objectUrl;
                        img.className = "w-full h-full object-cover";
                        
                        imgContainer.appendChild(img);
                        fileList.appendChild(imgContainer);
                        
                        img.onload = function() {
                            URL.revokeObjectURL(img.src);
                        }
                    });
                    
                    if(this.files.length > maxFiles) {
                        let moreInfo = document.createElement('div');
                        moreInfo.className = "col-span-full text-center text-gray-400 mt-2 text-xs";
                        moreInfo.innerText = `+ ${this.files.length - maxFiles} foto lainnya siap diunggah.`;
                        fileList.appendChild(moreInfo);
                    }
                } else {
                    fileList.classList.add('hidden');
                    fileList.classList.remove('grid', 'grid-cols-2', 'sm:grid-cols-3');
                }
            });

            // Event listener saat user mengganti pilihan pada Dropdown GPS
            gpsSelector.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                latInput.value = selectedOption.dataset.lat;
                lngInput.value = selectedOption.dataset.lng;
            });
        });
    </script>
</body>
</html>