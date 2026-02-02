<?php

namespace App\Filament\Resources\CashTransactions\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Illuminate\Support\Facades\Auth;

class CashTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                Select::make('type')
                    ->label('Jenis Transaksi')
                    ->options(fn () => \App\Models\User::find(Auth::id())?->hasRole('bendahara')
                        ? ['income' => 'Pemasukan']
                        : ['expense' => 'Pengeluaran']
                    )
                    ->required()
                    ->live(),

                TextInput::make('amount')
                    ->label('Jumlah')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                Textarea::make('description')
                    ->label('Keterangan')
                    ->columnSpan(2)
                    ->required(),

                FileUpload::make('proof')
                    ->label('Bukti Pengeluaran')
                    ->image()
                    ->directory('bukti-kas')
                    ->visibility('private')
                    ->columnSpan(2)
                    ->visible(fn (callable $get) => $get('type') === 'expense')
                    ->required(fn (callable $get) => $get('type') === 'expense'),

                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
            ]);
    }
}
