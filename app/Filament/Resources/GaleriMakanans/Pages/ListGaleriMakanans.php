<?php

namespace App\Filament\Resources\GaleriMakanans\Pages;

use App\Filament\Resources\GaleriMakanans\GaleriMakananResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGaleriMakanans extends ListRecords
{
    protected static string $resource = GaleriMakananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
