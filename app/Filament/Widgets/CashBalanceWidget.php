<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\CashBalance;

class CashBalanceWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $balance = CashBalance::first()?->balance ?? 0;

        return [
            Stat::make('Saldo Kas Kecil', 'Rp ' . number_format($balance, 0, ',', '.'))
                ->description('Saldo terkini')
                ->color('success'),
        ];
    }
}
