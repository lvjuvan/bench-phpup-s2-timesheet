<?php
declare(strict_types=1);

namespace Timesheet;

class Formatter
{
    public static function amount(float $value): string
    {
        return number_format($value, 2, ',', ' ');
    }

    public static function hours(float $value): string
    {
        $h = floor($value);
        $m = round(($value - $h) * 60);
        return sprintf('%d:%02d', $h, $m);
    }

    public static function pad(string $text, int $width, bool $right = false): string
    {
        $len = mb_strlen($text, 'UTF-8');
        if ($len >= $width) {
            return $text;
        }
        return $right ? str_repeat(' ', $width - $len) . $text : $text . str_repeat(' ', $width - $len);
    }
}
