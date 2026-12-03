<?php

namespace App\Filament\DeskWidgets;

use App\Models\TelemedicineBasicRecord;
use App\Models\TelemedicineBasicParty;
use App\Models\TelemedicineBasicCash;
use App\Models\TelemedicineBasicCrew;
use App\Models\TelemedicineBasicSupply;
use App\Models\TelemedicineBasicDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Telemedicine Basic', (string) TelemedicineBasicRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Telemedicine Basic', (string) TelemedicineBasicParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Crownandco', (string) TelemedicineBasicCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Toronto', (string) TelemedicineBasicCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Telemedicine Basic', (string) TelemedicineBasicSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Crownandco', (string) TelemedicineBasicDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
