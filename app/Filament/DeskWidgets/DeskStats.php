<?php

namespace App\Filament\DeskWidgets;

use App\Models\EnvelopeCat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Envelopes', (string) EnvelopeCat::query()->count())
                ->description('Envelope records')
                ->color('primary'),
        ];
    }
}
