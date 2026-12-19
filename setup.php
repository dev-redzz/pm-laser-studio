<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$CONFIG = require __DIR__ . '/config.php';
$c = $CONFIG['db'];
$dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset=utf8mb4";

$pdo = null;
for ($i = 1; $i <= 30; $i++) {
    try {
        $pdo = new PDO($dsn, $c['user'], $c['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        break;
    } catch (PDOException $ex) {
        fwrite(STDERR, "[setup] aguardando banco ({$i}/30): {$ex->getMessage()}\n");
        sleep(2);
    }
}
if (!$pdo) {
    fwrite(STDERR, "[setup] banco indisponível, o site vai subir mesmo assim.\n");
    exit(0);
}

$installed = $pdo->query("SHOW TABLES LIKE 'usuarios'")->fetchColumn();
if (!$installed) {
    $sql = file_get_contents(__DIR__ . '/database/schema.sql');
    foreach (array_filter(array_map('trim', preg_split('/;\s*\n/', $sql))) as $stmt) $pdo->exec($stmt);
    echo "[setup] banco instalado.\n";

    if ($pass = getenv('ADMIN_PASSWORD')) {
        $pdo->prepare('UPDATE usuarios SET senha_hash = ? WHERE usuario = ?')->execute([password_hash($pass, PASSWORD_DEFAULT), 'admin']);
        echo "[setup] senha do admin definida pela variável ADMIN_PASSWORD.\n";
    }
    if ($wa = getenv('WHATSAPP')) {
        $pdo->prepare("UPDATE configuracoes SET valor = ? WHERE chave = 'whatsapp'")->execute([$wa]);
    }
} else {
    echo "[setup] banco já instalado, nada a fazer.\n";
}
