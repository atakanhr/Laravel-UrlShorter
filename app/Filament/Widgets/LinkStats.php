<?php

namespace App\Filament\Widgets;

use App\Models\Link;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LinkStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Links', number_format(Link::count())),
            Stat::make('Clicks', number_format((int) Link::sum('clicks'))),
            Stat::make('New links, last 7 days', number_format(Link::where('created_at', '>=', now()->subDays(7))->count())),
        ];
    }
}
