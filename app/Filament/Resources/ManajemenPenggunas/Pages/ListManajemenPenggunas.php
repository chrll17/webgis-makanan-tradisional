<?php

namespace App\Filament\Resources\ManajemenPenggunas\Pages;

use App\Filament\Resources\ManajemenPenggunas\ManajemenPenggunaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListManajemenPenggunas extends ListRecords
{
    protected static string $resource = ManajemenPenggunaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
