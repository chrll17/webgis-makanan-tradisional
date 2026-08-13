<?php

namespace App\Filament\Resources\DetailMakanans\Pages;

use App\Filament\Resources\DetailMakanans\DetailMakananResource;
use App\Models\GaleriMakanan;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateDetailMakanan extends CreateRecord
{
    protected static string $resource = DetailMakananResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {

            /*
            |------------------------------------------
            | Ambil foto terlebih dahulu
            |------------------------------------------
            */

            $galeri = $this->data['galeri'] ?? [];

            /*
            |------------------------------------------
            | Hapus field virtual
            |------------------------------------------
            */

            unset($data['galeri']);

            /*
            |------------------------------------------
            | Simpan lokasi
            |------------------------------------------
            */

            $detail = static::getModel()::create($data);

            /*
            |------------------------------------------
            | Simpan galeri
            |------------------------------------------
            */

            foreach ($galeri as $foto) {

                GaleriMakanan::create([

                    'detail_makanan_id' => $detail->id,

                    'foto' => $foto,

                ]);

            }

            return $detail;

        });
    }
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Data Makanan Berhasil Ditambah';
    }
}
