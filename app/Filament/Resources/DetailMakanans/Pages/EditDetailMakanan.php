<?php

namespace App\Filament\Resources\DetailMakanans\Pages;

use App\Filament\Resources\DetailMakanans\DetailMakananResource;
use App\Models\GaleriMakanan;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditDetailMakanan extends EditRecord
{
    protected static string $resource = DetailMakananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data) {

            $galeri = $data['galeri'] ?? [];

            unset($data['galeri']);

            $record->update($data);

            /*
            |----------------------------------
            | Hapus galeri lama
            |----------------------------------
            */

            $record->galeriMakanan()->delete();

            /*
            |----------------------------------
            | Simpan galeri baru
            |----------------------------------
            */

            foreach ($galeri as $foto) {

                GaleriMakanan::create([

                    'detail_makanan_id' => $record->id,

                    'foto' => $foto,

                ]);

            }

            return $record;

        });
    }
    protected function getSavedNotificationTitle(): ?string
{
    return 'Data Makanan Berhasil Dirubah';
}
}


                                // namespace App\Filament\Resources\DetailMakanans\Pages;

                                // use App\Filament\Resources\DetailMakanans\DetailMakananResource;
                                // use Filament\Actions\DeleteAction;
                                // use Filament\Resources\Pages\EditRecord;

                                // class EditDetailMakanan extends EditRecord
                                // {
                                //     protected static string $resource = DetailMakananResource::class;

                                //     protected function getHeaderActions(): array
                                //     {
                                //         return [
                                //             DeleteAction::make(),
                                //         ];
                                //     }
                                // }