<?php

namespace App\Filament\DeskWidgets;

use App\Models\TransportLoyaltyRecord;
use App\Models\TransportLoyaltyParty;
use App\Models\TransportLoyaltyCash;
use App\Models\TransportLoyaltyCrew;
use App\Models\TransportLoyaltySupply;
use App\Models\TransportLoyaltyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Transport Loyalty', (string) TransportLoyaltyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Transport Loyalty', (string) TransportLoyaltyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live party rows')->color('primary'),            Stat::make('Money · Timberline', (string) TransportLoyaltyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Busan', (string) TransportLoyaltyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Transport Loyalty', (string) TransportLoyaltySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Timberline', (string) TransportLoyaltyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live diary rows')->color('primary'),
        ];
    }
}
