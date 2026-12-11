<?php
declare(strict_types=1);

namespace Timesheet;

/**
 * Formatting utilities (Swedish style).
 */
class Formatter
{
    /** Swedish style: space as thousands separator, comma as decimal sign. */
    public static function amount(float $value): string
    {
        return number_format($value, 2, ',', ' ');
    }

    public static function hours(float $value): string
    {
        $h = (int) floor($value);
        $m = (int) round(($value - $h) * 60);
        return sprintf('%d:%02d', $h, $m);
    }

    public static function pad(string $text, int $width, bool $right = false): string
    {
        // Use mb_strlen for proper length handling.
        $len = mb_strlen($text);
        if ($len >= $width) {
            return $text;
        }
        $pad = str_repeat(' ', $width - $len);
        return $right ? $pad . $text : $text . $pad;
    }
}
?>