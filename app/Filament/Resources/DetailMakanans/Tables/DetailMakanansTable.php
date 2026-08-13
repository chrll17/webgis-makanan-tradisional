<?php

namespace App\Filament\Resources\DetailMakanans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DetailMakanansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('makanan.nama_makanan')
                    ->label('Nama Makanan - Tempat')
                    ->getStateUsing(function ($record){
                        return $record->makanan->nama_makanan . ' - ' . $record->nama_tempat;
                    })
                    ->searchable(
                        query: function ($query, string $search): void {
                            $query
                                ->where('nama_tempat', 'like', "%{$search}%")
                                ->orWhereHas('makanan', function ($query) use ($search) {
                                    $query->where('nama_makanan', 'like', "%{$search}%");
                                });
                        }
                    )
                    ->sortable(false),
                TextColumn::make('alamat')
                    ->searchable(),
                TextColumn::make('latitude')
                    ->sortable(),
                TextColumn::make('longitude')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // filter nama makanan
                SelectFilter::make('makanan') 
                    ->relationship( 'makanan', 'nama_makanan' )
            ])
            ->recordActions([
                // aksi detail, edit, hapus
                ViewAction::make()
                    ->label('Detail')
                    ->icon('heroicon-o-eye'),
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square'),
                DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-o-trash'),
                // end aksi detail, edit, hapus
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
