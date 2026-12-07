<?php
// Class loading and global settings.
error_reporting(E_ALL & ~E_NOTICE);
date_default_timezone_set('Europe/Stockholm');

function __autoload($class)
{
    $file = dirname(__FILE__) . '/classes/' . str_replace('_', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
}

define('TS_VERSION', '2.4');
define('TS_ROOT', dirname(__FILE__));
