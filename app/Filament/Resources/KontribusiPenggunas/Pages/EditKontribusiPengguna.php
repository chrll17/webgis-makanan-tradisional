<?php

namespace App\Filament\Resources\KontribusiPenggunas\Pages;

use App\Filament\Resources\KontribusiPenggunas\KontribusiPenggunaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKontribusiPengguna extends EditRecord
{
    protected static string $resource = KontribusiPenggunaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
