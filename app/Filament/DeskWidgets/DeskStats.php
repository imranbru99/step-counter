<?php

namespace App\Filament\DeskWidgets;

use App\Models\StepDay;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Steps', (string) StepDay::query()->count())
                ->description('Steplog records')
                ->color('primary'),
        ];
    }
}
