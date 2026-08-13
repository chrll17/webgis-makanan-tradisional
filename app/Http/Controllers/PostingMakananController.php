<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PostingMakanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Exception;
use Illuminate\Support\Facades\DB;
class PostingMakananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('form-usulan');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        // 1. Validasi Input
        $validatedData = $request->validate([
            'nama_makanan' => 'required|string|max:255',
            'nama_tempat'  => 'required|string|max:255',
            'deskripsi'    => 'required|string',
            'alamat'       => 'required|string',
            'latitude'     => 'required|numeric|between:-90,90',
            'longitude'    => 'required|numeric|between:-180,180',
            
            // Validasi array foto
            'foto'         => 'required|array|max:5',
            'foto.*'       => 'image|mimes:jpeg,png,jpg|max:20048'
        ], [
            'foto.max'     => 'Maksimal foto yang dapat diunggah adalah 5 file.',
            'foto.*.image' => 'File yang diunggah harus berupa gambar.',
            'foto.*.max'   => 'Ukuran masing-masing foto tidak boleh lebih dari 2MB.'
        ]);

        // 2. Proses Upload Foto (Multiple)
        $imagePaths = [];

        try {
            // Gunakan Transaction agar jika database gagal, proses dibatalkan
            return DB::transaction(function () use ($request, &$imagePaths) {
        
                if ($request->hasFile('foto')) {
                    foreach ($request->file('foto') as $image) {
                        // Penamaan file unik
                        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                        // Simpan di storage/app/public/kuliner_tuban
                        $path = $image->storeAs('kuliner_tuban', $filename, 'public');
                        $imagePaths[] = $path;
                    }
                }

                // 3. Simpan ke Database
                $posting = new PostingMakanan();
                $posting->user_id      = Auth::id(); // Mengambil ID user yang sedang login
                $posting->nama_makanan = $request->nama_makanan;
                $posting->nama_tempat  = $request->nama_tempat;
                $posting->deskripsi    = $request->deskripsi;
                $posting->alamat       = $request->alamat;
                $posting->latitude     = $request->latitude;
                $posting->longitude    = $request->longitude;
                
                // Simpan array path ke database (jadi format JSON karena di-casting di Model)
                $posting->foto = $imagePaths; 
                
                // Catatan: 'status' tidak perlu di-set karena default-nya sudah 'pending' dari migration
                
                $posting->save();

                // 4. Redirect
                return redirect()->route('berandaindex')->with('success', 'Usulan kuliner tradisional berhasil dikirim dan menunggu validasi admin.');
            });
        } catch (Exception $e) {
            // Jika terjadi error saat simpan database, HAPUS kembali foto yang sudah sempat di-upload
            if (!empty($imagePaths)) {
                foreach ($imagePaths as $path) {
                    if (Storage::disk('public')->exists($path)) {
                        Storage::disk('public')->delete($path);
                    }
                }
            }

            // Kembalikan ke form dengan pesan error
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data ke database: ' . $e->getMessage()]);
        }
    }

    // Tampilkan riwayat khusus user tersebut
    public function riwayat()
    {
        $usulanSaya = PostingMakanan::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('riwayat', compact('usulanSaya'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Pengaman: Pastikan data itu milik si user dan statusnya bukan approved
        $usulan = PostingMakanan::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'rejected'])
            ->findOrFail($id);

        return view('edit', compact('usulan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $usulan = PostingMakanan::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'rejected'])
            ->findOrFail($id);

        // Validasi data masukan
        $validatedData = $request->validate([
            'nama_makanan'    => 'required|string|max:255',
            'nama_tempat'     => 'required|string|max:255',
            'deskripsi'       => 'required|string',
            'alamat'          => 'required|string',
            'latitude'        => 'required|numeric',
            'longitude'       => 'required|numeric',
            'foto.*'          => 'nullable|image|mimes:jpeg,png,jpg|max:20048',
            
            // Tambahkan 2 baris ini agar array foto_dihapus terjamin aman
            'foto_dihapus'    => 'nullable|array',
            'foto_dihapus.*'  => 'string'
        ]);

        // 1. Ambil data foto lama yang saat ini ada di database
        $fotoLama = is_array($usulan->foto) ? $usulan->foto : (json_decode($usulan->foto, true) ?? []);

        // 2. Cek apakah ada foto lama yang sengaja dihapus oleh user lewat UI
        if ($request->has('foto_dihapus')) {
            foreach ($request->foto_dihapus as $oldPath) {
                // Hapus file fisik dari folder storage public
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
                // Buang path tersebut dari array $fotoLama
                $fotoLama = array_diff($fotoLama, [$oldPath]);
            }
            // Reset susunan index array agar tetap berurutan (0, 1, 2, dst)
            $fotoLama = array_values($fotoLama);
        }

        // 3. Urus upload foto baru jika ada
        if ($request->hasFile('foto')) {
            $uploadedPhotos = [];
            foreach ($request->file('foto') as $file) {
                // Tetap simpan ke folder 'kuliner_tuban' sesuai konfigurasi Filament milikmu
                $path = $file->store('kuliner_tuban', 'public'); 
                $uploadedPhotos[] = $path;
            }
            
            // GABUNGKAN array foto lama yang tersisa dengan array foto baru
            $fotoLama = array_merge($fotoLama, $uploadedPhotos);
        }

        // 4. Simpan kembali hasil akhir array foto ke kolom database
        $usulan->foto = $fotoLama;

        // Update teks & koordinat
        $usulan->nama_makanan = $validatedData['nama_makanan'];
        $usulan->nama_tempat  = $validatedData['nama_tempat'];
        $usulan->deskripsi    = $validatedData['deskripsi'];
        $usulan->alamat       = $validatedData['alamat'];
        $usulan->latitude     = $validatedData['latitude'];
        $usulan->longitude    = $validatedData['longitude'];
        
        // Poin Utama: Reset status jadi pending dan hapus catatan penolakan admin
        $usulan->status = 'pending';
        $usulan->catatan_validasi = null; 

        $usulan->save();

        return redirect()->route('postingmakananriwayat')
            ->with('success', 'Usulan berhasil diperbarui dan dikirim ulang ke Admin untuk ditinjau.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Proteksi IDOR: Pastikan record yang dicari benar-benar milik user yang sedang login
        $usulan = PostingMakanan::where('user_id', auth()->id())->findOrFail($id);

        // 1. Dekode kolom foto untuk mendapatkan path file fisik
        $daftarFoto = is_array($usulan->foto) 
            ? $usulan->foto 
            : (json_decode($usulan->foto, true) ?? []);

        // 2. Loop untuk menghapus setiap file foto di dalam storage jika file-nya ada
        foreach ($daftarFoto as $pathFoto) {
            if (Storage::disk('public')->exists($pathFoto)) {
                Storage::disk('public')->delete($pathFoto);
            }
        }

        // 3. Hapus baris data dari database
        $usulan->delete();

        // 4. Alihkan kembali dengan notifikasi sukses
        return redirect()->route('postingmakananriwayat')
            ->with('success', 'Usulan kuliner beserta seluruh berkas foto pendukungnya berhasil dihapus secara permanen.');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

}
