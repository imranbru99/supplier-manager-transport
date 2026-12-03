<?php

namespace App\Filament\DeskWidgets;

use App\Models\SupplierManagerTransportRecord;
use App\Models\SupplierManagerTransportParty;
use App\Models\SupplierManagerTransportCash;
use App\Models\SupplierManagerTransportCrew;
use App\Models\SupplierManagerTransportSupply;
use App\Models\SupplierManagerTransportDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Supplier Manager Transport', (string) SupplierManagerTransportRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Supplier Manager Transport', (string) SupplierManagerTransportParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live party rows')->color('primary'),            Stat::make('Money · Pioneerline', (string) SupplierManagerTransportCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Medellin', (string) SupplierManagerTransportCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Supplier Manager Transport', (string) SupplierManagerTransportSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pioneerline', (string) SupplierManagerTransportDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live diary rows')->color('primary'),
        ];
    }
}
