<?php

namespace App\Filament\Resources\GaleriMakanans\Pages;

use App\Filament\Resources\GaleriMakanans\GaleriMakananResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGaleriMakanan extends EditRecord
{
    protected static string $resource = GaleriMakananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
