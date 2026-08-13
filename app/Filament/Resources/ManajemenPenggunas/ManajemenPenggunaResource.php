<?php

// namespace App\Filament\Resources\ManajemenPenggunas;

// use App\Filament\Resources\ManajemenPenggunas\Pages\CreateManajemenPengguna;
// use App\Filament\Resources\ManajemenPenggunas\Pages\EditManajemenPengguna;
// use App\Filament\Resources\ManajemenPenggunas\Pages\ListManajemenPenggunas;
// use App\Filament\Resources\ManajemenPenggunas\Schemas\ManajemenPenggunaForm;
// use App\Filament\Resources\ManajemenPenggunas\Tables\ManajemenPenggunasTable;
// use App\Models\ManajemenPengguna;
// use BackedEnum;
// use Filament\Resources\Resource;
// use Filament\Schemas\Schema;
// use Filament\Support\Icons\Heroicon;
// use Filament\Tables\Table;

// class ManajemenPenggunaResource extends Resource
// {
//     protected static ?string $model = ManajemenPengguna::class;

//     protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

//     public static function form(Schema $schema): Schema
//     {
//         return ManajemenPenggunaForm::configure($schema);
//     }

//     public static function table(Table $table): Table
//     {
//         return ManajemenPenggunasTable::configure($table);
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
//             'index' => ListManajemenPenggunas::route('/'),
//             'create' => CreateManajemenPengguna::route('/create'),
//             'edit' => EditManajemenPengguna::route('/{record}/edit'),
//         ];
//     }
// }
