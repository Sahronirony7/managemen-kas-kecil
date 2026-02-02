<?php

namespace App\Filament\Resources\CashRequests\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class CashRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('amount')
                ->label('Nominal')
                ->required()
                ->prefix('Rp')
                ->numeric(),

            Forms\Components\Textarea::make('purpose')
                ->label('Tujuan Permintaan Kas')
                ->required()
                ->columnSpanFull(),
        ]);
    }
}
