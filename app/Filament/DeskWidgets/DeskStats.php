<?php

namespace App\Filament\DeskWidgets;

use App\Models\VaultItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Vault', (string) VaultItem::query()->count())
                ->description('Vaultshelf records')
                ->color('primary'),
        ];
    }
}
