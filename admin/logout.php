<?php
define('ADMIN_PUBLIC', true);
require __DIR__ . '/_layout.php';
$_SESSION = [];
session_regenerate_id(true);
redirect(url('admin/login.php'));
