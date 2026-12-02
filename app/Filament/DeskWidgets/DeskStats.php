<?php

namespace App\Filament\DeskWidgets;

use App\Models\PhraseDrill;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Phrases', (string) PhraseDrill::query()->count())
                ->description('Phrasebook records')
                ->color('primary'),
        ];
    }
}
