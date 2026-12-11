<?php
// Autoload via Composer and legacy class aliases.
error_reporting(E_ALL & ~E_NOTICE);
date_default_timezone_set('Europe/Stockholm');

require_once __DIR__ . '/vendor/autoload.php';

// Legacy autoload fallback for backward compatibility.
// Register an autoloader that mirrors the old __autoload behavior.
spl_autoload_register(function (string $class): void {
    // Convert namespace separators to directory separators.
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Class alias mappings for old global class names to new namespaced versions.
class_alias('Timesheet\\Biller', 'Biller');
class_alias('Timesheet\\Money', 'Money');
class_alias('Timesheet\\Rate', 'Rate');
class_alias('Timesheet\\Registry', 'Registry');
class_alias('Timesheet\\Csv\\Reader', 'Csv_Reader');
class_alias('Timesheet\\Customer', 'Customer');
class_alias('Timesheet\\Invoice', 'Invoice');
class_alias('Timesheet\\Formatter', 'Formatter');
class_alias('Timesheet\\TimeEntry', 'TimeEntry');
class_alias('Timesheet\\Vat', 'Vat');

define('TS_VERSION', '2.4');
define('TS_ROOT', __DIR__);
