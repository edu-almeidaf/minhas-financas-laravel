<?php

namespace App\Observers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Storage;

class TransactionObserver
{
    public function deleted(Transaction $transaction): void
    {
        if ($transaction->file) {
            Storage::disk('public')->delete('receipts/'.$transaction->file);
        }
    }
}
