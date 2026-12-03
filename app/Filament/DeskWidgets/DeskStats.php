<?php

namespace App\Filament\DeskWidgets;

use App\Models\RealEstateCrmRecord;
use App\Models\RealEstateCrmParty;
use App\Models\RealEstateCrmCash;
use App\Models\RealEstateCrmCrew;
use App\Models\RealEstateCrmSupply;
use App\Models\RealEstateCrmDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Real Estate CRM', (string) RealEstateCrmRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Real Estate CRM', (string) RealEstateCrmParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live party rows')->color('primary'),            Stat::make('Money · Atlastable', (string) RealEstateCrmCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Shanghai', (string) RealEstateCrmCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Real Estate CRM', (string) RealEstateCrmSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Atlastable', (string) RealEstateCrmDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live diary rows')->color('primary'),
        ];
    }
}
