<?php

namespace App\Filament\Resources\DetailMakanans\Pages;

use App\Filament\Resources\DetailMakanans\DetailMakananResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDetailMakanan extends ViewRecord
{
    protected static string $resource = DetailMakananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
