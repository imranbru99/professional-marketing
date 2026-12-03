<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalMarketingRecord;
use App\Models\ProfessionalMarketingParty;
use App\Models\ProfessionalMarketingCash;
use App\Models\ProfessionalMarketingCrew;
use App\Models\ProfessionalMarketingSupply;
use App\Models\ProfessionalMarketingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Marketing', (string) ProfessionalMarketingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Marketing', (string) ProfessionalMarketingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live party rows')->color('primary'),            Stat::make('Money · Lanterngate', (string) ProfessionalMarketingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Penang', (string) ProfessionalMarketingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Marketing', (string) ProfessionalMarketingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lanterngate', (string) ProfessionalMarketingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live diary rows')->color('primary'),
        ];
    }
}
