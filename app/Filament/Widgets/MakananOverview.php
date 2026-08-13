<?php

namespace App\Filament\Widgets;

use App\Models\Lokasi;
use App\Models\Makanan;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MakananOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Makanan', Makanan::count()),
            Stat::make('Total Lokasi', Lokasi::count()),
            Stat::make('Total Pengguna', User::count()),
        ];
    }
}
