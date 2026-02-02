<?php

namespace App\Filament\Resources\CashRequests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Auth;


class CashRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Pemohon')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('purpose')
                    ->label('Keperluan')
                    ->limit(30),

                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'info'    => 'verified',
                        'success' => 'approved',
                        'danger'  => 'rejected',
                    ]),

                TextColumn::make('approvedByBendahara.name')
                    ->label('Bendahara')
                    ->placeholder('-'),

                TextColumn::make('approvedByKetua.name')
                    ->label('Ketua')
                    ->placeholder('-'),

                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y'),
            ])

            ->actions([

    // 👁️ View
    \Filament\Actions\ViewAction::make(),

    // ✏️ Edit (hanya pending)
    \Filament\Actions\EditAction::make()
        ->visible(fn ($record) =>
            $record->status === 'pending' &&
            \App\Models\User::find(Auth::id())?->hasRole('staff')

        ),

    // ✅ Verifikasi Bendahara
    Action::make('verify')
        ->label('Verifikasi')
        ->icon('heroicon-o-check-circle')
        ->color('info')
        ->requiresConfirmation()
        ->visible(fn ($record) =>
            \App\Models\User::find(Auth::id())?->hasRole('bendahara') &&
            $record->status === 'pending'
        )
        ->action(function ($record) {
            $record->update([
                'status' => 'verified',
                'approved_by_bendahara' => Auth::id(),
            ]);
        }),

    // 👍 Approve Ketua
    Action::make('approve')
        ->label('Approve')
        ->icon('heroicon-o-hand-thumb-up')
        ->color('success')
        ->requiresConfirmation()
        ->visible(fn ($record) =>
            \App\Models\User::find(Auth::id())?->hasRole('ketua') &&
            $record->status === 'verified'
        )
        ->action(function ($record) {
            $record->update([
                'status' => 'approved',
                'approved_by_ketua' => Auth::id(),
            ]);
        }),

    // ❌ Reject Ketua
    Action::make('reject')
        ->label('Reject')
        ->icon('heroicon-o-x-circle')
        ->color('danger')
        ->requiresConfirmation()
        ->visible(fn ($record) =>
            \App\Models\User::find(Auth::id())?->hasRole('ketua') &&
            in_array($record->status, ['pending', 'verified'])
        )
        ->action(function ($record) {
            $record->update([
                'status' => 'rejected',
                'approved_by_ketua' => Auth::id(),
            ]);
        }),
])


            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
