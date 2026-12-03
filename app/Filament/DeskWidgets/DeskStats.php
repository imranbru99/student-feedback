<?php

namespace App\Filament\DeskWidgets;

use App\Models\StudentFeedbackRecord;
use App\Models\StudentFeedbackParty;
use App\Models\StudentFeedbackCash;
use App\Models\StudentFeedbackCrew;
use App\Models\StudentFeedbackSupply;
use App\Models\StudentFeedbackDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Student Feedback', (string) StudentFeedbackRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Student Feedback', (string) StudentFeedbackParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live party rows')->color('primary'),            Stat::make('Money · Copperroom', (string) StudentFeedbackCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Osaka', (string) StudentFeedbackCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Student Feedback', (string) StudentFeedbackSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Copperroom', (string) StudentFeedbackDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live diary rows')->color('primary'),
        ];
    }
}
