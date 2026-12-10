<?php
declare(strict_types=1);

namespace Timesheet\Csv;

class Reader
{
    public string $delimiter = ';';

    public function read(string $file): array
    {
        $rows = [];
        $fh = fopen($file, 'r');
        $header = fgetcsv($fh, 0, $this->delimiter, '"', "\\");
        while (($line = fgetcsv($fh, 0, $this->delimiter, '"', "\\")) !== false) {
            if (count($line) < 5 || (isset($line[0][0]) && $line[0][0] == '#')) {
                continue;
            }
            $rows[] = $line;
        }
        fclose($fh);
        return $rows;
    }
}
