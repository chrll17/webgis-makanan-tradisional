<?php

// namespace App\Services;

// use App\Models\LokasiKuliner;
// use App\Models\GaleriLokasi;
// use App\Models\Kuliner;
// use App\Models\PostingKuliner;
// use Illuminate\Support\Facades\DB;

// class DataKulinerService
// {
//     public function store(array $data)
//     {
//         DB::transaction(function () use ($data) {

//             // 1. Cari atau buat makanan
//             $makanan = Kuliner::firstOrCreate(
//                 [
//                     'nama_makanan' => $data['nama_makanan']
//                 ]
//             );

//             // 2. Simpan lokasi
//             $lokasi = LokasiKuliner::create([
//                 'kuliner_id'       => $makanan->id,
//                 'nama_tempat'      => $data['nama_tempat'],
//                 'deskripsi'        => $data['deskripsi'],
//                 'bahan_utama'      => $data['bahan_utama'],
//                 'proses_pembuatan' => $data['proses_pembuatan'],
//                 'alamat'           => $data['alamat'],
//                 'latitude'         => $data['latitude'],
//                 'longitude'        => $data['longitude'],
//             ]);

//             // 3. Simpan foto
//             if (! empty($data['foto'])) {

//                 foreach ($data['foto'] as $foto) {

//                     GaleriLokasi::create([
//                         'lokasi_kuliner_id' => $lokasi->id,
//                         'foto' => $foto,
//                     ]);

//                 }

//             }

//         });
//     }
//     public function update(LokasiKuliner $lokasi, array $data)
// {
//     DB::transaction(function () use ($lokasi, $data) {

//         // update makanan

//         // update lokasi

//         // tambah foto

//         // hapus foto

//         // ganti foto

//     });
// }
//     public function delete(LokasiKuliner $lokasi)
// {
//     DB::transaction(function () use ($lokasi) {

//         foreach ($lokasi->galeriLokasi as $foto) {

//             // hapus file

//             $foto->delete();

//         }

//         $lokasi->delete();

//     });
// }
//     public function approve(PostingKuliner $posting)
// {
    
// }
// }