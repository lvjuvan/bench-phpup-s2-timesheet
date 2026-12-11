<?php
declare(strict_types=1);

namespace Timesheet\Csv;

/**
 * CSV reader for timesheet files.
 */
class Reader
{
    private string $delimiter = ';';

    /**
     * @return array<int, array<string>>
     */
    public function read(string $file): array
    {
        $rows = [];
        $fh = fopen($file, 'r');
        if ($fh === false) {
            throw new \RuntimeException('Unable to open file: ' . $file);
        }
        // Skip header line.
        fgetcsv($fh, 0, $this->delimiter, '"', '\\');
        while (($line = fgetcsv($fh, 0, $this->delimiter, '"', '\\')) !== false) {
            if (count($line) < 5 || $line[0][0] === '#') {
                continue;
            }
            $rows[] = $line;
        }
        fclose($fh);
        return $rows;
    }
}
?>