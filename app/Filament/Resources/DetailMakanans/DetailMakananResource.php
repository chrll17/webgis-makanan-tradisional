<?php

// namespace App\Filament\Resources\DetailMakanans;

// use App\Filament\Resources\DetailMakanans\Pages\CreateDetailMakanan;
// use App\Filament\Resources\DetailMakanans\Pages\EditDetailMakanan;
// use App\Filament\Resources\DetailMakanans\Pages\ListDetailMakanans;
// use App\Filament\Resources\DetailMakanans\Pages\ViewDetailMakanan;
// use App\Filament\Resources\DetailMakanans\Schemas\DetailMakananForm;
// use App\Filament\Resources\DetailMakanans\Tables\DetailMakanansTable;
// use App\Models\DetailMakanan;
// use BackedEnum;
// use Filament\Resources\Resource;
// use Filament\Schemas\Schema;
// use Filament\Support\Icons\Heroicon;
// use Filament\Tables\Table;

// class DetailMakananResource extends Resource
// {
//     protected static ?string $model = DetailMakanan::class;

//     protected static string|BackedEnum|null $navigationIcon = Heroicon::Document;

//     protected static ?string $recordTitleAttribute = 'nama_tempat';

//     // untuk mengganti nama
//     protected static ?string $modelLabel = 'Detail Makanan';
//     protected static ?string $pluralModelLabel = 'Detail Makanan';
//     // end untuk mengganti nama

//     public static function form(Schema $schema): Schema
//     {
//         return DetailMakananForm::configure($schema);
//     }

//     public static function table(Table $table): Table
//     {
//         return DetailMakanansTable::configure($table);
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
//             'index' => ListDetailMakanans::route('/'),
//             'create' => CreateDetailMakanan::route('/create'),
//             'view' => ViewDetailMakanan::route('/{record}'),
//             'edit' => EditDetailMakanan::route('/{record}/edit'),
//         ];
//     }
// }
