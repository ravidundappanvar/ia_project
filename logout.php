<?php
require_once __DIR__.'/includes/db.php';
session_unset(); session_destroy();
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$prefix = ($base === '' || $base === '/') ? '' : $base;
header('Location: '.($prefix ? $prefix.'/' : '').'login.php'); exit;
