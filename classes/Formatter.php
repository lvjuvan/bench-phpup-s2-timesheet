<?php
class Formatter
{
    /** Swedish style: space as thousands separator, comma as decimal sign. */
    static function amount($value)
    {
        return number_format($value, 2, ',', ' ');
    }

    static function hours($value)
    {
        $h = floor($value);
        $m = round(($value - $h) * 60);
        return sprintf('%d:%02d', $h, $m);
    }

    static function pad($text, $width, $right = false)
    {
        $len = strlen(utf8_decode($text));
        if ($len >= $width) {
            return $text;
        }
        return $right ? str_repeat(' ', $width - $len) . $text : $text . str_repeat(' ', $width - $len);
    }
}
