<?php

namespace App\Helpers;

use App\Models\Transaction;

class TransactionHelper
{
    public static function generateUniqueTrxId(): string
    {
        $prefix = 'LOVIO';
        do {
            $randomString = $prefix . mt_rand(1000, 9999); // HLRANG1293918
        } while (Transaction::where('kode_booking', $randomString)->exists());

        return $randomString;
    }
}