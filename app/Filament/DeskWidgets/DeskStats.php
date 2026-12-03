<?php

namespace App\Filament\DeskWidgets;

use App\Models\PropertyLoyaltyRecord;
use App\Models\PropertyLoyaltyParty;
use App\Models\PropertyLoyaltyCash;
use App\Models\PropertyLoyaltyCrew;
use App\Models\PropertyLoyaltySupply;
use App\Models\PropertyLoyaltyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Property Loyalty', (string) PropertyLoyaltyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Property Loyalty', (string) PropertyLoyaltyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Umbertable', (string) PropertyLoyaltyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Johannesburg', (string) PropertyLoyaltyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Property Loyalty', (string) PropertyLoyaltySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Umbertable', (string) PropertyLoyaltyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
