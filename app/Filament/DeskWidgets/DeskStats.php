<?php

namespace App\Filament\DeskWidgets;

use App\Models\SalesActivity;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Activity', (string) SalesActivity::query()->count())
                ->description('Activityline records')
                ->color('primary'),
        ];
    }
}
