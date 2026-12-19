<?php
$env = fn(string $k, $default = null) => ($v = getenv($k)) !== false && $v !== '' ? $v : $default;

return [
    'db' => [
        'host' => $env('MYSQLHOST', '127.0.0.1'),
        'port' => (int)$env('MYSQLPORT', 3306),
        'name' => $env('MYSQLDATABASE', 'pmlaser'),
        'user' => $env('MYSQLUSER', 'root'),
        'pass' => $env('MYSQLPASSWORD', ''),
    ],
    'base_url' => $env('BASE_URL'),
    'site_url' => $env('SITE_URL'),
    'upload_max_mb' => (int)$env('UPLOAD_MAX_MB', 15),
];
