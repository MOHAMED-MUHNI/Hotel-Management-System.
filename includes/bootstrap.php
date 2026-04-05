<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config = require __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/csrf.php';
