<?php

namespace App\Filament\Admin\Pages;

use App\Models\Ticket;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dashboard Admin';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static string $routePath = '/';

    public function getWidgets(): array
    {
        return [DashboardStats::class];
    }
}

class DashboardStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Tiket', Ticket::count())->description('Semua laporan masuk')->icon('heroicon-o-ticket')->color('primary'),
            Stat::make('Menunggu', Ticket::where('status', 'pending')->count())->description('Perlu ditindaklanjuti')->icon('heroicon-o-clock')->color('warning'),
            Stat::make('Diproses', Ticket::where('status', 'in_progress')->count())->description('Sedang ditangani')->icon('heroicon-o-arrow-path')->color('info'),
            Stat::make('Selesai', Ticket::where('status', 'completed')->count())->description('Tiket terselesaikan')->icon('heroicon-o-check-circle')->color('success'),
        ];
    }
}
