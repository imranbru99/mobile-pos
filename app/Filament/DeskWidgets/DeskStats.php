<?php

namespace App\Filament\DeskWidgets;

use App\Models\MobilePosRecord;
use App\Models\MobilePosParty;
use App\Models\MobilePosCash;
use App\Models\MobilePosCrew;
use App\Models\MobilePosSupply;
use App\Models\MobilePosDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Mobile POS', (string) MobilePosRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Mobile POS', (string) MobilePosParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Northworks', (string) MobilePosCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Colombo', (string) MobilePosCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Mobile POS', (string) MobilePosSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Northworks', (string) MobilePosDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
