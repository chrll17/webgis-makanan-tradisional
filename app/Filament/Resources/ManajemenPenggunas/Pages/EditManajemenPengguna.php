<?php

namespace App\Filament\Resources\ManajemenPenggunas\Pages;

use App\Filament\Resources\ManajemenPenggunas\ManajemenPenggunaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditManajemenPengguna extends EditRecord
{
    protected static string $resource = ManajemenPenggunaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
