<?php
class Csv_Reader
{
    var $delimiter = ';';

    function read($file)
    {
        $rows = array();
        $fh = fopen($file, 'r');
        $header = fgetcsv($fh, 0, $this->delimiter);
        while (($line = fgetcsv($fh, 0, $this->delimiter)) !== false) {
            if (count($line) < 5 || $line[0]{0} == '#') {
                continue;
            }
            $rows[] = $line;
        }
        fclose($fh);
        return $rows;
    }
}
