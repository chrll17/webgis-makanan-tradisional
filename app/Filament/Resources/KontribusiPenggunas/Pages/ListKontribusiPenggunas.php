<?php

namespace App\Filament\Resources\KontribusiPenggunas\Pages;

use App\Filament\Resources\KontribusiPenggunas\KontribusiPenggunaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKontribusiPenggunas extends ListRecords
{
    protected static string $resource = KontribusiPenggunaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
