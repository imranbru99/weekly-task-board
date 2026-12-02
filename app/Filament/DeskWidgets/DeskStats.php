<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeekCard;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Board', (string) WeekCard::query()->count())
                ->description('Weekboard records')
                ->color('primary'),
        ];
    }
}
