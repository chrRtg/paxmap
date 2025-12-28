<?php

namespace App\Filament\Widgets;

use App\Models\Pdgallerycategory;
use App\Models\User;
use App\Models\Pdlocation;
use App\Models\Pdgalleryimage;
use App\Models\Pdgalleryvoting;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardNumberWidgets extends BaseWidget
{
    protected function getStats(): array
    {
        $clicks = User::query()
        ->selectRaw("COUNT(CASE WHEN created_at > ? THEN 1 END) as last30days", [now()->subDays(30)])
        ->first();

        $locs = Pdlocation::query()
        ->selectRaw("COUNT(CASE WHEN created_at > ? THEN 1 END) as last30days", [now()->subDays(30)])
        ->first();

        $imgs = Pdgalleryimage::query()
        ->selectRaw("COUNT(CASE WHEN created_at > ? THEN 1 END) as last30days", [now()->subDays(30)])
        ->first();

        $votes = Pdgalleryvoting::query()
        ->selectRaw("COUNT(CASE WHEN created_at > ? THEN 1 END) as last30days", [now()->subDays(30)])
        ->first();

        return [
            Stat::make('Locations 30 Days', $locs->last30days),
            Stat::make('Gallery Images 30 Days', $imgs->last30days),
            Stat::make('Gallery Votions 30 Days', $votes->last30days),
            Stat::make('Registrations 30 Days', $clicks->last30days),
            Stat::make('Locations', Pdlocation::query()->count()),
            Stat::make('Gallery Images', Pdgalleryimage::query()->count()),
            Stat::make('Gallery Votions', Pdgalleryvoting::query()->count()),
            Stat::make('Users', User::query()->count()),
        ];
    }
}
