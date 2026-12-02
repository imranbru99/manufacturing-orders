<?php

namespace App\Filament\DeskWidgets;

use App\Models\MakeOrder;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Make orders', (string) MakeOrder::query()->count())
                ->description('Makeorder records')
                ->color('primary'),
        ];
    }
}
