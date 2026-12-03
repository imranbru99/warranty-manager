<?php

namespace App\Filament\DeskWidgets;

use App\Models\WarrantyManagerRecord;
use App\Models\WarrantyManagerParty;
use App\Models\WarrantyManagerCash;
use App\Models\WarrantyManagerCrew;
use App\Models\WarrantyManagerSupply;
use App\Models\WarrantyManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Warranty Manager', (string) WarrantyManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Warranty Manager', (string) WarrantyManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live party rows')->color('primary'),            Stat::make('Money · Beaconbarn', (string) WarrantyManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Bangkok', (string) WarrantyManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Warranty Manager', (string) WarrantyManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Beaconbarn', (string) WarrantyManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live diary rows')->color('primary'),
        ];
    }
}
