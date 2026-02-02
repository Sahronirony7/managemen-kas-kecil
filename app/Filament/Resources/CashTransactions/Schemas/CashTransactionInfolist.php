<?php

namespace App\Filament\Resources\CashTransactions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Schema;

class CashTransactionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('user.name')
                    ->label('User')
                    ->numeric(),

                TextEntry::make('type')
                    ->label('Jenis Transaksi')
                    ->numeric(),

                TextEntry::make('amount')
                    ->label('Jumlah')
                    ->money('IDR')
                    ->numeric(),

                TextEntry::make('description')
                    ->label('Keterangan')
                    ->numeric(),

                ImageEntry::make('proof')
                    ->label('Bukti Pengeluaran')
                    ->disk('private')
                    ->height(200)
                    ->visible(fn ($record) => $record->type === 'expense'),

                TextEntry::make('updated_at')
                    ->label('Tanggal')
                    ->dateTime(),

            ]);
    }
}
