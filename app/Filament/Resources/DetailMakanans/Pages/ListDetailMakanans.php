<?php

namespace App\Filament\Resources\DetailMakanans\Pages;

use App\Filament\Resources\DetailMakanans\DetailMakananResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDetailMakanans extends ListRecords
{
    protected static string $resource = DetailMakananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
