<?php
require dirname(__FILE__) . '/../bootstrap.php';

$args = $argv;
array_shift($args);
$file = null;
$only = null;
$write = false;
$number = 1001;
$date = date('Y-m-d');
while (count($args)) {
    $a = array_shift($args);
    if ($a == '--customer') {
        $only = array_shift($args);
    } elseif ($a == '--write') {
        $write = true;
    } elseif ($a == '--number') {
        $number = (int) array_shift($args);
    } elseif ($a == '--date') {
        $date = array_shift($args);
    } else {
        $file = $a;
    }
}
if (!$file) {
    fwrite(STDERR, "usage: php bin/invoice.php <timesheet.csv> [--customer CODE] [--number N] [--date YYYY-MM-DD] [--write]\n");
    exit(2);
}

$reader = new Csv_Reader();
$biller = new Biller(Registry::instance(), $number);
$invoices = $biller->bill($reader->read($file), $date, $only);

foreach ($biller->warnings as $w) {
    fwrite(STDERR, "warning: $w\n");
}
$grand = 0;
foreach ($invoices as $inv) {
    $text = $inv->render();
    $grand += $inv->total()->getAmount();
    if ($write) {
        @mkdir(TS_ROOT . '/out');
        file_put_contents(TS_ROOT . '/out/' . $inv->number . '-' . $inv->customer->code . '.txt', $text);
        echo "wrote out/{$inv->number}-{$inv->customer->code}.txt\n";
    } else {
        echo $text . "\n";
    }
}
echo count($invoices) . " invoice(s), total " . Formatter::amount($grand) . "\n";
