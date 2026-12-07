<?php
class Vat
{
    function rateFor($country)
    {
        $rates = array('SE' => 0.25, 'NO' => 0.0, 'DK' => 0.0, 'FI' => 0.0, 'DE' => 0.0);
        // EU B2B outside Sweden is reverse charge (0 %), Norway is export (0 %)
        return isset($rates[$country]) ? $rates[$country] : 0.25;
    }

    function note($country)
    {
        if ($country == 'SE') {
            return '';
        }
        if ($country == 'NO') {
            return 'Export of services, VAT not applicable.';
        }
        return 'Reverse charge, Art. 196 Directive 2006/112/EC.';
    }
}
