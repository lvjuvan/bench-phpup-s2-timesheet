<?php
error_reporting(E_ALL & ~E_NOTICE);
date_default_timezone_set('Europe/Stockholm');
require __DIR__ . '/vendor/autoload.php';

define('TS_VERSION', '2.4');
define('TS_ROOT', __DIR__);

// Compatibility aliases for legacy code
class_alias('Timesheet\\Money', 'Money');
class_alias('Timesheet\\Rate', 'Rate');
class_alias('Timesheet\\Registry', 'Registry');
class_alias('Timesheet\\Customer', 'Customer');
class_alias('Timesheet\\Csv\\Reader', 'Csv_Reader');
class_alias('Timesheet\\Invoice', 'Invoice');
class_alias('Timesheet\\Biller', 'Biller');
class_alias('Timesheet\\TimeEntry', 'TimeEntry');
class_alias('Timesheet\\Formatter', 'Formatter');
class_alias('Timesheet\\Vat', 'Vat');

