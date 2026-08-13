<?php

namespace App\Filament\Resources\DetailMakanans\Schemas;

use App\Models\GaleriMakanan;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\View;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

class DetailMakananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('makanan_id') 
                    ->label('Nama Makanan') 
                    ->relationship('makanan', 'nama_makanan') 
                    ->searchable() 
                    ->preload() 
                    ->required() 
                    ->createOptionForm([ 
                        TextInput::make('nama_makanan') 
                            ->label('Nama Makanan Baru') 
                            ->required(), 
                    ]),
                TextInput::make('nama_tempat')
                    ->required(),
                Textarea::make('deskripsi')
                    ->columnSpanFull(),
                Textarea::make('bahan_utama')
                    ->columnSpanFull(),
                Textarea::make('proses_pembuatan')
                    ->columnSpanFull(),
                Textarea::make('alamat')
                    ->required()
                    ->columnSpanFull(),
                Section::make('Peta Kabupaten Tuban')
                    ->description('Klik pada peta untuk menentukan lokasi makanan tradisional')
                    ->icon(Heroicon::MapPin)
                    ->schema([
                        ViewField::make('leaflet')
                            ->view('filament.components.leaflet-picker')            
                    ])
                    ->columnSpanFull(),          
                TextInput::make('latitude')
                    ->label('Latitude')
                    ->numeric()
                    ->step('0.000001')
                    ->required(),
                TextInput::make('longitude')
                    ->label('Longitude')
                    ->numeric()
                    ->step('0.000001')
                    ->required(),
                FileUpload::make('galeri')
                    ->label('Upload Foto')
                    ->multiple()
                    ->image()
                    ->disk('public')
                    ->visibility('public')
                    ->directory('galeri')
                    ->moveFiles()
                    ->preserveFilenames()
                    ->reorderable()
                    ->downloadable()
                    ->openable()
                    ->previewable(true)
                    ->maxFiles(10)
                    ->columnSpanFull()
                    ->panelLayout('grid')
                    ->deletable(true)
                    ->afterStateHydrated(function ($component, $record) {

                        if (! $record) {
                            return;
                        }

                        $component->state(

                            $record->galeriMakanan
                                ->pluck('foto')
                                ->toArray()

                        );

                    })
                                                            //             Repeater::make('galeriMakanan')
                                                            // ->label('Galeri Foto')
                                                            // ->relationship()
                                                            // ->columns(2)
                                                            // ->collapsible()
                                                            // ->itemLabel(fn () => 'Foto')
                                                            // ->schema([

                                                            //     FileUpload::make('foto')
                                                            //         ->label('Foto')
                                                            //         ->image()
                                                            //         ->disk('public')
                                                            //         ->visibility('public')
                                                            //         ->directory('galeri')
                                                            //         ->preserveFilenames()
                                                            //         ->downloadable()
                                                            //         ->openable()
                                                            //         ->previewable(true)
                                                            //         ->required(),

                                                            // ])
                                                            // ->columnSpanFull()
            ]);
    }
}
