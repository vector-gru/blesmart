<?php

namespace App\Services;

/**
 * Formatting helpers for the Back Office.
 *
 * All monetary amounts in the Back Office are in XAF (FCFA).
 * FCFA has no subdivision so we display zero decimal places.
 * We still store amounts with 2 decimal places in the DB for precision.
 */
class BizFormatter
{
    /**
     * Format an XAF amount for display — e.g. 50000 → "50,000 FCFA"
     */
    public static function money(float|int|string $amount): string
    {
        return number_format((float) $amount, 0, '.', ',') . ' FCFA';
    }

    /**
     * Format a compact amount with the currency prefix — e.g. "FCFA 50,000"
     * Useful for table cells where you want currency clearly on the left.
     */
    public static function moneyPrefix(float|int|string $amount): string
    {
        return 'FCFA ' . number_format((float) $amount, 0, '.', ',');
    }

    /**
     * Short month name — e.g. month=3 → "Mar"
     */
    public static function monthShort(int $month): string
    {
        return \Carbon\Carbon::createFromDate(null, $month, 1)->format('M');
    }

    /**
     * Full month + year — e.g. 2025, 3 → "March 2025"
     */
    public static function monthYear(int $year, int $month): string
    {
        return \Carbon\Carbon::createFromDate($year, $month, 1)->format('F Y');
    }
}
