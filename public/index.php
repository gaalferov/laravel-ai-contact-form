<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Suppress PHP 8.5 deprecation warnings from Laravel's database config
// (PDO::MYSQL_ATTR_SSL_CA renamed to Pdo\Mysql::ATTR_SSL_CA)
// Remove this line once laravel/framework ships a fix.
error_reporting(E_ALL & ~E_DEPRECATED);

require __DIR__ . '/../vendor/autoload.php';

(require_once __DIR__ . '/../bootstrap/app.php')
    ->handleRequest(Request::capture());
