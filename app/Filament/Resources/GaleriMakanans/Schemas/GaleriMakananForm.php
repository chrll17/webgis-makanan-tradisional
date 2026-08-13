<?php

namespace App\Filament\Resources\GaleriMakanans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GaleriMakananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('detail_makanan_id')
                    ->required()
                    ->numeric(),
                TextInput::make('foto')
                    ->required(),
            ]);
    }
}
