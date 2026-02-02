<?php

namespace App\Filament\Resources\CashTransactions;

use App\Filament\Resources\CashTransactions\Pages\CreateCashTransaction;
use App\Filament\Resources\CashTransactions\Pages\EditCashTransaction;
use App\Filament\Resources\CashTransactions\Pages\ListCashTransactions;
use App\Filament\Resources\CashTransactions\Pages\ViewCashTransaction;
use App\Filament\Resources\CashTransactions\Schemas\CashTransactionForm;
use App\Filament\Resources\CashTransactions\Schemas\CashTransactionInfolist;
use App\Filament\Resources\CashTransactions\Tables\CashTransactionsTable;
use App\Models\CashTransaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class CashTransactionResource extends Resource
{
    protected static ?string $model = CashTransaction::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Transaksi Kas';

    protected static ?string $pluralModelLabel = 'Transaksi Kas';

    protected static ?string $modelLabel = 'Transaksi Kas';

    protected static ?string $recordTitleAttribute = 'description';

    //protected static ?string $navigationGroup = 'Keuangan';

    protected static ?int $navigationSort = 3;

    /**
     * =========================
     * FORM
     * =========================
     */
    public static function form(Schema $schema): Schema
    {
        return CashTransactionForm::configure($schema);
    }
/**
     * INFOLIST
     */
    public static function infolist(Schema $schema): Schema
    {
        return CashTransactionInfolist::configure($schema);
    }
    /**
     * =========================
     * TABLE
     * =========================
     */
    public static function table(Table $table): Table
    {
        return CashTransactionsTable::configure($table);
    }

    /**
     * =========================
     * ROLE-BASED QUERY
     * =========================
     * Staff hanya melihat transaksi miliknya
     * Bendahara & Ketua melihat semua
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (Auth::check() && 
        \App\Models\User::find(Auth::id())?->hasRole('staff')) {
        $query->where('user_id', Auth::id());
    }

        return $query;
    }

    /**
     * =========================
     * PERMISSION (Shield Ready)
     * =========================
     */
    public static function canCreate(): bool
    {
        return Auth::check() && 
        \App\Models\User::find(Auth::id())?->hasAnyRole(['bendahara', 'staff']);
    }

    public static function canEdit($record): bool
    {
       return Auth::check() && 
        \App\Models\User::find(Auth::id())?->hasRole('bendahara');
    }

    public static function canDelete($record): bool
    {
        return Auth::check() && 
        \App\Models\User::find(Auth::id())?->hasRole('bendahara');
    }

    /**
     * =========================
     * PAGES
     * =========================
     */
    public static function getPages(): array
    {
        return [
            'index'  => ListCashTransactions::route('/'),
            'create' => CreateCashTransaction::route('/create'),
            'view'   => ViewCashTransaction::route('/{record}'),
            'edit'   => EditCashTransaction::route('/{record}/edit'),
        ];
    }
}
