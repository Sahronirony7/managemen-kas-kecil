<?php

namespace App\Filament\Resources\CashRequests;

use App\Filament\Resources\CashRequests\Pages\CreateCashRequest;
use App\Filament\Resources\CashRequests\Pages\EditCashRequest;
use App\Filament\Resources\CashRequests\Pages\ListCashRequests;
use App\Filament\Resources\CashRequests\Pages\ViewCashRequest;
use App\Filament\Resources\CashRequests\Schemas\CashRequestForm;
use App\Filament\Resources\CashRequests\Schemas\CashRequestInfolist;
use App\Filament\Resources\CashRequests\Tables\CashRequestsTable;
use App\Models\CashRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;


class CashRequestResource extends Resource
{
    protected static ?string $model = CashRequest::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Pengajuan Kas';
    protected static ?string $pluralModelLabel = 'Pengajuan Kas';
    protected static ?string $modelLabel = 'Pengajuan Kas';
    protected static ?string $recordTitleAttribute = 'purpose';
    //error//protected static $navigationGroup = 'Keuangan';
    protected static ?int $navigationSort = 2;

    /**
     * FORM
     */
    public static function form(Schema $schema): Schema
    {
        return CashRequestForm::configure($schema);
    }

    /**
     * INFOLIST
     */
    public static function infolist(Schema $schema): Schema
    {
        return CashRequestInfolist::configure($schema);
    }

    /**
     * TABLE
     */
    public static function table(Table $table): Table
    {
        return CashRequestsTable::configure($table);
    }

    /**
     * ROLE-BASED QUERY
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
     * PERMISSION (Shield + Manual)
     */
    public static function canCreate(): bool
{
    return Auth::check() && 
        \App\Models\User::find(Auth::id())?->hasRole('staff')
;
}


   public static function canEdit($record): bool
{
    return Auth::check()
        && \App\Models\User::find(Auth::id())?->hasRole('staff')
        && $record->status === 'pending';
}


   public static function canDelete($record): bool
{
    return Auth::check()
        && \App\Models\User::find(Auth::id())?->hasRole('staff')
        && $record->status === 'pending';
}

    /**
     * PAGES
     */
    public static function getPages(): array
    {
        return [
            'index'  => ListCashRequests::route('/'),
            'create' => CreateCashRequest::route('/create'),
            'view'   => ViewCashRequest::route('/{record}'),
            'edit'   => EditCashRequest::route('/{record}/edit'),
        ];
    }
}
