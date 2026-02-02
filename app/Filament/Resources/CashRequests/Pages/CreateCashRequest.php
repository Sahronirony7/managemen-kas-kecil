<?php

namespace App\Filament\Resources\CashRequests\Pages;

use App\Filament\Resources\CashRequests\CashRequestResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateCashRequest extends CreateRecord
{
    protected static string $resource = CashRequestResource::class;

    protected function canCreate(): bool
    {
          return Auth::check() &&
            \App\Models\User::find(Auth::id())?->hasRole('staff');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';
        $data['approved_by_bendahara'] = null;
        $data['approved_by_ketua'] = null;

        return $data;
    }
}
