<?php

// namespace App\Filament\Resources\KontribusiPenggunas;

// use App\Filament\Resources\KontribusiPenggunas\Pages\CreateKontribusiPengguna;
// use App\Filament\Resources\KontribusiPenggunas\Pages\EditKontribusiPengguna;
// use App\Filament\Resources\KontribusiPenggunas\Pages\ListKontribusiPenggunas;
// use App\Filament\Resources\KontribusiPenggunas\Schemas\KontribusiPenggunaForm;
// use App\Filament\Resources\KontribusiPenggunas\Tables\KontribusiPenggunasTable;
// use App\Models\PostingMakanan;
// use BackedEnum;
// use Filament\Resources\Resource;
// use Filament\Schemas\Schema;
// use Filament\Support\Icons\Heroicon;
// use Filament\Tables\Table;

// class KontribusiPenggunaResource extends Resource
// {
//     protected static ?string $model = PostingMakanan::class;

//     protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

//     protected static ?string $modelLabel = 'Kontribusi Pengguna';

//     protected static ?string $pluralModelLabel = 'Kontribusi Pengguna';

//     public static function form(Schema $schema): Schema
//     {
//         return KontribusiPenggunaForm::configure($schema);
//     }

//     public static function table(Table $table): Table
//     {
//         return KontribusiPenggunasTable::configure($table);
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
//             'index' => ListKontribusiPenggunas::route('/'),
//             'create' => CreateKontribusiPengguna::route('/create'),
//             'edit' => EditKontribusiPengguna::route('/{record}/edit'),
//         ];
//     }
// }
