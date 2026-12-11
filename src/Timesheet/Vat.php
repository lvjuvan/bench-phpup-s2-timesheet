<?php
declare(strict_types=1);

namespace Timesheet;

/**
 * VAT handling.
 */
class Vat
{
    public static function rateFor(string $country): float
    {
        $rates = [
            'SE' => 0.25,
            'NO' => 0.0,
            'DK' => 0.0,
            'FI' => 0.0,
            'DE' => 0.0,
        ];
        return $rates[$country] ?? 0.25;
    }

    public static function note(string $country): string
    {
        if ($country === 'SE') {
            return '';
        }
        if ($country === 'NO') {
            return 'Export of services, VAT not applicable.';
        }
        return 'Reverse charge, Art. 196 Directive 2006/112/EC.';
    }
}
?>