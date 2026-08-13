<?php

namespace App\Http\Controllers;

use App\Models\Beranda;
use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use App\Models\Makanan;
use App\Models\LokasiMakanan;
use App\Models\PostingMakanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil dari tabel pivot lokasi_makanans beserta relasinya
        $daftarMakanan = LokasiMakanan::with(['makanan', 'lokasi'])
            ->latest()
            ->get();

        // Menghitung jumlah makanan dari database
        $totalMakanan = Makanan::count();

        // Menghitung jumlah lokasi. 
        // (Bisa dari tabel lokasi terpisah, atau menghitung lokasi unik di tabel makanan)
        $totalPersebaran = Lokasi::count(); 
        
        // Alternatif jika lokasi ada di dalam tabel foods:
        // $totalLokasi = Food::distinct('lokasi_id')->count('lokasi_id');

        // Mengambil data untuk peta GIS (sesuaikan dengan query peta Anda saat ini)
        $makanans = LokasiMakanan::with(['makanan', 'lokasi'])
            ->get()
            ->map(function ($item) {
                return [
                    'id'           => $item->id,
                    'nama_makanan' => $item->makanan->nama_makanan ?? '',
                    'nama_tempat'  => $item->lokasi->nama_tempat ?? '',
                    'deskripsi'    => $item->deskripsi,
                    'latitude'     => $item->lokasi->latitude ?? null,
                    'longitude'    => $item->lokasi->longitude ?? null,
                    'foto'         => $item->foto,
                ];
            });

        // 2. Ambil data lini masa usulan warga beserta relasi user pengusulnya
        // Diurutkan dari yang paling baru (latest)
        $usulanlist = PostingMakanan::with('user')->latest()->get();

        // Mengirim data ke view 'home' (sesuaikan dengan nama file blade Anda)
        return view('index', compact('totalMakanan', 'totalPersebaran','makanans','usulanlist','daftarMakanan'));
    }

    /**
     * ENDPOINT API GEOJSON (Versi Optimasi PostGIS ST_AsGeoJSON)
     */
    public function getGeoJson()
    {
        // Langsung query menggunakan JOIN dan fungsi bawaan PostGIS: ST_AsGeoJSON
        $daftarMakanan = DB::table('lokasi_makanans')
            ->join('lokasis', 'lokasi_makanans.lokasi_id', '=', 'lokasis.id')
            ->join('makanans', 'lokasi_makanans.makanan_id', '=', 'makanans.id')
            ->select(
                'lokasi_makanans.id',
                'makanans.nama_makanan',
                'lokasis.nama_tempat',
                'lokasi_makanans.deskripsi',
                'lokasi_makanans.foto',
                // PostGIS otomatis merubah kolom geom menjadi format geometri GeoJSON
                DB::raw('ST_AsGeoJSON(lokasis.geom) as geometry')
            )
            ->get();

        $features = [];

        foreach ($daftarMakanan as $item) {
            $features[] = [
                'type' => 'Feature',
                // Karena ST_AsGeoJSON menghasilkan string JSON, kita decode agar menjadi objek di PHP
                'geometry' => json_decode($item->geometry), 
                'properties' => [
                    'id'           => $item->id,
                    'nama_makanan' => $item->nama_makanan ?? 'Tanpa Nama',
                    'nama_tempat'  => $item->nama_tempat ?? '',
                    'deskripsi'    => $item->deskripsi,
                    'foto'         => $item->foto ? asset('storage/' . $item->foto) : null,
                    'url_detail'   => route('detailmakanan', $item->id)
                ]
            ];
        }

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features
        ]);
    }

    /**
     * ENDPOINT API GEOJSON: Mengambil semua persebaran makanan untuk Leaflet.js
     */
    // <!-- public function getGeoJson()
    // {
    //     // Mengambil data dari tabel pivot beserta relasi makanan dan lokasinya
    //     $daftarMakanan = LokasiMakanan::with(['makanan', 'lokasi'])->get();

    //     $features = [];

    //     foreach ($daftarMakanan as $item) {
    //         // Pastikan data lokasi dan koordinatnya ada
    //         if ($item->lokasi && $item->lokasi->latitude && $item->lokasi->longitude) {
    //             $features[] = [
    //                 'type' => 'Feature',
    //                 'geometry' => [
    //                     'type' => 'Point',
    //                     // Wajib perhatikan urutan standar GeoJSON: [Longitude, Latitude]
    //                     'coordinates' => [
    //                         (float) $item->lokasi->longitude,
    //                         (float) $item->lokasi->latitude
    //                     ]
    //                 ],
    //                 'properties' => [
    //                     'id'           => $item->id,
    //                     'nama_makanan' => $item->makanan->nama_makanan ?? 'Tanpa Nama',
    //                     'nama_tempat'  => $item->lokasi->nama_tempat ?? '',
    //                     'deskripsi'    => $item->deskripsi,
    //                     // Cek apakah ada foto, jika ada format menjadi URL lengkap
    //                     'foto'         => $item->foto ? asset('storage/' . $item->foto) : null,
    //                     'url_detail'   => route('detailmakanan', $item->id)
    //                 ]
    //             ];
    //         }
    //     }

    //     // Susun menjadi format standar GeoJSON FeatureCollection
    //     return response()->json([
    //         'type' => 'FeatureCollection',
    //         'features' => $features
    //     ]);
    // } -->

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Mengambil data detail beserta relasi makanan dan lokasi
        $detail = LokasiMakanan::with(['makanan', 'lokasi'])->findOrFail($id);

        // Mengambil menu/makanan lain yang ada di warung/lokasi yang sama (kecuali makanan yang sedang dibuka)
        $menuLain = LokasiMakanan::with('makanan')
            ->where('lokasi_id', $detail->lokasi_id)
            ->where('id', '!=', $detail->id)
            ->get();

        return view('detailmakanan', compact('detail', 'menuLain'));
    }

    public function cariTerdekat(Request $request)
    {
        // 1. Validasi input koordinat user dan radius (dalam meter)
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'radius' => 'required|numeric', // dalam satuan meter
        ]);

        $lat = $request->lat;
        $lng = $request->lng;
        $radius = $request->radius;

        // Query Spasial PostGIS memanfaatkan kolom 'geom' dari tabel lokasis
        $makanans = DB::table('lokasi_makanans')
            ->join('lokasis', 'lokasi_makanans.lokasi_id', '=', 'lokasis.id')
            ->join('makanans', 'lokasi_makanans.makanan_id', '=', 'makanans.id')
            ->select(
                'lokasi_makanans.id',
                'makanans.nama_makanan',
                'lokasis.nama_tempat',
                'lokasis.alamat',
                'lokasis.latitude',
                'lokasis.longitude',
                'lokasi_makanans.deskripsi',
                'lokasi_makanans.foto',
                // Menghitung jarak dari titik GPS user ke kolom GEOM di tabel lokasis
                DB::raw("ST_Distance(
                    lokasis.geom::geography,
                    ST_SetSRID(ST_MakePoint($lng, $lat), 4326)::geography
                ) as jarak_meter")
            )
            // ST_DWithin menyeleksi titik di dalam radius menggunakan Spatial Index
            ->whereRaw("ST_DWithin(
                lokasis.geom::geography,
                ST_SetSRID(ST_MakePoint($lng, $lat), 4326)::geography,
                ?
            )", [$radius])
            ->orderBy('jarak_meter', 'asc')
            ->get();

        return response()->json([
            'status' => 'success',
            'posisi_user' => ['lat' => $lat, 'lng' => $lng],
            'radius_m' => $radius,
            'total_ditemukan' => $makanans->count(),
            'data' => $makanans
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Beranda $beranda)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Beranda $beranda)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Beranda $beranda)
    {
        //
    }
}
