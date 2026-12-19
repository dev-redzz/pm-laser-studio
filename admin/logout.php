<?php
define('ADMIN_PUBLIC', true);
require __DIR__ . '/_layout.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('admin/'));
csrf_check();
$_SESSION = [];
session_regenerate_id(true);
redirect(url('admin/login.php'));
