<?php

namespace App\Observers;

use App\Models\CashTransaction;

class CashTransactionObserver
{
    /**
     * Handle the CashTransaction "created" event.
     */
   public function created(CashTransaction $transaction)
    {
        $balance = \App\Models\CashBalance::firstOrCreate([]);

        if ($transaction->type === 'income') {
            $balance->increment('balance', $transaction->amount);
        }

        if ($transaction->type === 'expense') {
            $balance->decrement('balance', $transaction->amount);
        }
    }

    /**
     * Handle the CashTransaction "updated" event.
     */
    public function updated(CashTransaction $cashTransaction): void
    {
        //
    }

    /**
     * Handle the CashTransaction "deleted" event.
     */
    public function deleted(CashTransaction $cashTransaction): void
    {
        //
    }

    /**
     * Handle the CashTransaction "restored" event.
     */
    public function restored(CashTransaction $cashTransaction): void
    {
        //
    }

    /**
     * Handle the CashTransaction "force deleted" event.
     */
    public function forceDeleted(CashTransaction $cashTransaction): void
    {
        //
    }
}
