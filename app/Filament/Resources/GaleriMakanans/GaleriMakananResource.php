<?php

// namespace App\Filament\Resources\GaleriMakanans;

// use App\Filament\Resources\GaleriMakanans\Pages\CreateGaleriMakanan;
// use App\Filament\Resources\GaleriMakanans\Pages\EditGaleriMakanan;
// use App\Filament\Resources\GaleriMakanans\Pages\ListGaleriMakanans;
// use App\Filament\Resources\GaleriMakanans\Schemas\GaleriMakananForm;
// use App\Filament\Resources\GaleriMakanans\Tables\GaleriMakanansTable;
// use App\Models\GaleriMakanan;
// use BackedEnum;
// use Filament\Resources\Resource;
// use Filament\Schemas\Schema;
// use Filament\Support\Icons\Heroicon;
// use Filament\Tables\Table;

// class GaleriMakananResource extends Resource
// {
//     protected static ?string $model = GaleriMakanan::class;

//     protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

//     protected static ?string $recordTitleAttribute = 'foto';

//     public static function form(Schema $schema): Schema
//     {
//         return GaleriMakananForm::configure($schema);
//     }

//     public static function table(Table $table): Table
//     {
//         return GaleriMakanansTable::configure($table);
//     }

//     public static function getRelations(): array
//     {
//         return [
//             //
//         ];
//     }

//     public static function getPages(): array
//     {
//         return [
//             'index' => ListGaleriMakanans::route('/'),
//             'create' => CreateGaleriMakanan::route('/create'),
//             'edit' => EditGaleriMakanan::route('/{record}/edit'),
//         ];
//     }
// }
