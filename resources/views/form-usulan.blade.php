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
<body class="bg-darkBg text-gray-300 font-sans antialiased pt-16 sm:pt-20">

    <!-- NAVBAR SIMPLE -->
    <nav class="fixed top-0 w-full z-50 bg-darkBg/90 backdrop-blur-sm border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-2">
                <div class="flex-shrink-0 flex items-center gap-2 sm:gap-3 min-w-0">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-primary rounded flex items-center justify-center text-darkBg font-bold text-lg sm:text-xl flex-shrink-0">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-white font-bold text-sm sm:text-lg leading-tight truncate">SIG KULINER</h1>
                    </div>
                </div>
                <div class="flex-shrink-0">
                    <!-- Tombol Kembali ke Beranda -->
                    <a href="{{ route('berandaindex') }}" class="text-gray-400 hover:text-white transition flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm font-medium border border-gray-700 px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg hover:border-gray-500 bg-darkerBg sm:bg-transparent">
                        <i class="fa-solid fa-arrow-left"></i> <span class="hidden sm:inline">Kembali</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN FORM -->
    <section class="py-8 sm:py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            
            <div class="mb-6 sm:mb-8 text-center">
                <h2 class="text-xl sm:text-3xl font-bold text-white mb-2 sm:mb-3">Usulkan Kuliner Tradisional</h2>
                <p class="text-gray-400 text-xs sm:text-sm">Bagikan lokasi kuliner tersembunyi yang Anda temukan agar masuk ke dalam Peta SIG Tuban.</p>
            </div>

            <div class="bg-cardBg border border-gray-800 rounded-2xl shadow-2xl overflow-hidden">
                
                <form action="{{ route('postingmakananstore') }}" method="POST" enctype="multipart/form-data" class="p-4 sm:p-6 md:p-8 space-y-6 sm:space-y-8">
                    @csrf
                    
                    <!-- BAGIAN 1: INFORMASI UMUM -->
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-white border-b border-gray-800 pb-2 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-bowl-food text-primary"></i> 1. Informasi Kuliner
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                            <!-- Nama Makanan -->
                            <div>
                                <label class="block text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1 sm:mb-1.5">Nama Makanan <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_makanan" placeholder="Contoh: Ampo" 
                                    class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm text-white placeholder-gray-600 focus:outline-none transition @error('nama_makanan') is-invalid @enderror" value="{{ old('nama_makanan') }}">

                                @error('nama_makanan')
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Nama Tempat -->
                            <div>
                                <label class="block text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1 sm:mb-1.5">Nama Tempat <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_tempat" placeholder="Contoh: Warung Mak Tun" required
                                    class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm text-white placeholder-gray-600 focus:outline-none transition @error('nama_tempat') is-invalid @enderror" value="{{ old('nama_tempat') }}">

                                @error('nama_tempat')
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Deskripsi (Full Width) -->
                            <div class="md:col-span-2">
                                <label class="block text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1 sm:mb-1.5">Deskripsi<span class="text-red-500">*</span></label>
                                <textarea name="deskripsi" rows="3" placeholder="Deskripsikan makanan & tempatnya..." required
                                    class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm text-white placeholder-gray-600 focus:outline-none transition resize-none @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>

                                @error('deskripsi')
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 2: FOTO DOKUMENTASI (SUMBER KOORDINAT) -->
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-white border-b border-gray-800 pb-2 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-camera text-primary"></i> 2. Foto Dokumentasi
                        </h3>
                        <div>
                            <div class="bg-blue-900/20 border border-blue-900/50 rounded-lg p-2.5 sm:p-3 text-[11px] sm:text-sm text-blue-300 flex items-start gap-2.5 sm:gap-3 mb-4">
                                <i class="fa-solid fa-circle-info mt-0.5"></i>
                                <p>Unggah foto yang diambil langsung dari kamera HP. Sistem akan memindai foto untuk mengisi koordinat secara otomatis, namun Anda **tetap bisa mengeditnya secara manual**.</p>
                            </div>

                            <label class="block text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Unggah Foto (Bisa lebih dari 1) <span class="text-red-500">*</span></label>
                            
                            <div class="border-2 border-dashed border-gray-700 hover:border-primary/50 rounded-xl p-6 sm:p-8 text-center cursor-pointer bg-darkBg transition group relative">
                                <input type="file" name="foto[]" id="fileUpload" multiple accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required>
                                
                                <i class="fa-solid fa-images text-gray-600 group-hover:text-primary text-3xl sm:text-4xl mb-2 sm:mb-3 block transition"></i>
                                <span class="text-xs sm:text-sm text-gray-300 block font-medium mb-1">Sentuh / seret file foto ke sini</span>
                                <span class="text-[10px] sm:text-xs text-gray-500 block">Format: JPG, JPEG, PNG (Maks. 5 file)</span>
                                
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
                        <h3 class="text-base sm:text-lg font-bold text-white border-b border-gray-800 pb-2 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-location-dot text-primary"></i> 3. Koordinat & Alamat
                        </h3>
                        
                        <div class="space-y-4">
                            <!-- Notifikasi Status GPS -->
                            <div id="gpsStatus" class="hidden rounded-lg p-2.5 sm:p-3 text-[11px] sm:text-sm flex items-start sm:items-center gap-2.5 sm:gap-3 font-medium transition-all"></div>

                            <!-- Dropdown Pilihan GPS -->
                            <div id="gpsSelectorContainer" class="hidden bg-darkerBg border border-gray-800 p-3 sm:p-4 rounded-xl space-y-2">
                                <label class="block text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-primary">
                                    <i class="fa-solid fa-list-ul mr-1"></i> Pilih Sumber Koordinat:
                                </label>
                                <select id="gpsSelector" class="w-full bg-darkBg border border-gray-700 rounded-lg px-3 py-2 sm:py-2.5 text-xs sm:text-sm text-white focus:outline-none focus:border-primary cursor-pointer truncate">
                                    <!-- Opsi diisi otomatis via JavaScript -->
                                </select>
                                <p class="text-[10px] sm:text-[11px] text-gray-500 leading-relaxed">Pilih salah satu titik yang terdeteksi dari foto. Anda dapat menyesuaikan nilainya secara manual di bawah.</p>
                            </div>

                            <!-- Input Koordinat -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1 sm:mb-1.5">Latitude <span class="text-red-500">*</span></label>
                                    <input type="text" id="latitude" name="latitude" placeholder="Otomatis / Ketik manual..." required
                                        class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm text-white placeholder-gray-600 focus:outline-none transition" value="{{ old('latitude') }}">
                                </div>
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1 sm:mb-1.5">Longitude <span class="text-red-500">*</span></label>
                                    <input type="text" id="longitude" name="longitude" placeholder="Otomatis / Ketik manual..." required
                                        class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm text-white placeholder-gray-600 focus:outline-none transition" value="{{ old('longitude') }}">
                                </div>
                            </div>
                            <p class="text-[10px] sm:text-[11px] text-gray-500 leading-relaxed -mt-1 sm:-mt-2">
                                <i class="fa-solid fa-pen text-primary/70 mr-1"></i> Nilai koordinat di atas dapat Anda ubah manual jika posisi dari foto kurang akurat.
                            </p>

                            <!-- Alamat Lengkap -->
                            <div class="pt-2">
                                <label class="block text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1 sm:mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
                                <textarea name="alamat" rows="2" placeholder="Contoh: Jl. Veteran No. 12, Tuban" required
                                    class="w-full bg-darkBg border border-gray-800 focus:border-primary rounded-xl px-3 py-2.5 sm:px-4 sm:py-3 text-xs sm:text-sm text-white placeholder-gray-600 focus:outline-none transition resize-none @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>

                                @error('alamat')
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SUBMIT BUTTON -->
                    <div class="pt-4 sm:pt-6 border-t border-gray-800">
                        <button type="submit" class="w-full bg-primary hover:bg-primaryHover text-darkBg font-bold text-base sm:text-lg py-3.5 sm:py-4 rounded-xl transition shadow-[0_0_15px_rgba(255,184,0,0.3)] flex items-center justify-center gap-2 transform active:scale-[0.98]">
                            <i class="fa-solid fa-paper-plane"></i> Kirim Usulan
                        </button>
                        <p class="text-center text-[10px] sm:text-xs text-gray-500 mt-3 sm:mt-4 px-2">
                            Dengan mengirim, Anda setuju data akan ditinjau oleh admin sebelum ditampilkan.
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
                gpsStatus.className = 'hidden rounded-lg p-2.5 sm:p-3 text-[11px] sm:text-sm flex items-start sm:items-center gap-2.5 sm:gap-3 font-medium transition-all';
                gpsSelectorContainer.classList.add('hidden');
                gpsSelector.innerHTML = '';
                
                if (this.files && this.files.length > 0) {
                    fileList.classList.remove('hidden', 'flex-col');
                    fileList.classList.add('grid', 'grid-cols-2', 'sm:grid-cols-3', 'gap-2', 'sm:gap-3', 'mt-4', 'w-full');
                    
                    const maxFiles = 5;
                    const fileCount = Math.min(this.files.length, maxFiles);
                    const filesArray = Array.from(this.files).slice(0, fileCount);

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

                    if (uniqueGpsList.length === 0) {
                        latInput.value = '';
                        lngInput.value = '';
                        
                        gpsStatus.classList.remove('hidden');
                        gpsStatus.classList.add('bg-yellow-900/20', 'border', 'border-yellow-800', 'text-yellow-400');
                        gpsStatus.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-base sm:text-lg shrink-0 mt-0.5 sm:mt-0"></i> <span>GPS tidak ditemukan, silakan isi koordinat manual.</span>';
                    } 
                    else if (uniqueGpsList.length === 1) {
                        const data = uniqueGpsList[0];
                        latInput.value = data.lat;
                        lngInput.value = data.lng;
                        
                        gpsStatus.classList.remove('hidden');
                        gpsStatus.classList.add('bg-green-900/20', 'border', 'border-green-800', 'text-green-400');
                        gpsStatus.innerHTML = `<i class="fa-solid fa-check-circle text-base sm:text-lg shrink-0 mt-0.5 sm:mt-0"></i> <span>Koordinat otomatis terisi dari foto (${data.fileName}).</span>`;
                    } 
                    else {
                        uniqueGpsList.forEach((data, index) => {
                            const option = document.createElement('option');
                            option.value = index;
                            option.textContent = `${data.fileName} (Lat: ${data.lat}, Lng: ${data.lng})`;
                            option.dataset.lat = data.lat;
                            option.dataset.lng = data.lng;
                            gpsSelector.appendChild(option);
                        });

                        latInput.value = uniqueGpsList[0].lat;
                        lngInput.value = uniqueGpsList[0].lng;

                        gpsSelectorContainer.classList.remove('hidden');
                        gpsStatus.classList.remove('hidden');
                        gpsStatus.classList.add('bg-blue-900/20', 'border', 'border-blue-800', 'text-blue-300');
                        gpsStatus.innerHTML = '<i class="fa-solid fa-layer-group text-base sm:text-lg shrink-0 mt-0.5 sm:mt-0"></i> <span>Beberapa lokasi terdeteksi. Pilih salah satu.</span>';
                    }

                    filesArray.forEach(file => {
                        if (!file.type.startsWith('image/')) return;

                        const objectUrl = URL.createObjectURL(file);
                        const imgContainer = document.createElement('div');
                        imgContainer.className = "relative rounded-lg overflow-hidden border border-gray-700 aspect-square sm:aspect-video bg-gray-800";
                        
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
                        moreInfo.className = "col-span-full text-center text-gray-400 mt-1 text-[10px] sm:text-xs";
                        moreInfo.innerText = `+ ${this.files.length - maxFiles} foto lainnya siap diunggah.`;
                        fileList.appendChild(moreInfo);
                    }
                } else {
                    fileList.classList.add('hidden');
                    fileList.classList.remove('grid', 'grid-cols-2', 'sm:grid-cols-3');
                }
            });

            gpsSelector.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                latInput.value = selectedOption.dataset.lat;
                lngInput.value = selectedOption.dataset.lng;
            });
        });
    </script>
</body>
</html>