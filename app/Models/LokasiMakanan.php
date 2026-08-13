<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['lokasi_id','makanan_id','deskripsi','foto'])]
class LokasiMakanan extends Model
{
    // 🔥 WAJIB DITAMBAHKAN: Memberi tahu Laravel bahwa kolom 'foto' berisi banyak file (array)
    protected $casts = [
        'foto' => 'array',
    ];
    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function makanan()
    {
        return $this->belongsTo(Makanan::class);
    }
}
