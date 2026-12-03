<?php

namespace App\Filament\DeskWidgets;

use App\Models\AssemblyLineTrackerRecord;
use App\Models\AssemblyLineTrackerParty;
use App\Models\AssemblyLineTrackerCash;
use App\Models\AssemblyLineTrackerCrew;
use App\Models\AssemblyLineTrackerSupply;
use App\Models\AssemblyLineTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Assembly Line Tracker', (string) AssemblyLineTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Assembly Line Tracker', (string) AssemblyLineTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Harborforge', (string) AssemblyLineTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lisbon', (string) AssemblyLineTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Assembly Line Tracker', (string) AssemblyLineTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Harborforge', (string) AssemblyLineTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
