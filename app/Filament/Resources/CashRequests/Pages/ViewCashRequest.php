<?php

namespace App\Filament\Resources\CashRequests\Pages;

use App\Filament\Resources\CashRequests\CashRequestResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCashRequest extends ViewRecord
{
    protected static string $resource = CashRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
