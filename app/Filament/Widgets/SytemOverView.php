<?php

namespace App\Filament\Widgets;

use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use App\Models\Category;
use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SytemOverView extends StatsOverviewWidget
{
    use HasWidgetShield;
    protected static ?int $sort = 0;
    protected function getStats(): array
    {
        return [
            Stat::make('Number of User',User::count()),
            Stat::make('Number of Client',Client::count()),
            Stat::make('Number of Project',Project::count()),
            Stat::make('Number of Task',Task::count())
        ];
    }
}
