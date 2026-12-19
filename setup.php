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

    if ($wa = getenv('WHATSAPP')) {
        $pdo->prepare("UPDATE configuracoes SET valor = ? WHERE chave = 'whatsapp'")->execute([$wa]);
    }
} else {
    echo "[setup] banco já instalado.\n";
}

$pdo->exec("CREATE TABLE IF NOT EXISTS login_tentativas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip VARCHAR(45) NOT NULL,
  momento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (ip, momento)
) ENGINE=InnoDB");
$pdo->exec('DELETE FROM login_tentativas WHERE momento < NOW() - INTERVAL 1 DAY');

$pass = (string)getenv('ADMIN_PASSWORD');
if ($pass !== '') {
    $st = $pdo->prepare("SELECT valor FROM configuracoes WHERE chave = 'admin_env_hash'");
    $st->execute();
    $stored = (string)$st->fetchColumn();
    if ($stored === '' || !password_verify($pass, $stored)) {
        $id = $pdo->query('SELECT id FROM usuarios ORDER BY id LIMIT 1')->fetchColumn();
        if ($id) {
            $pdo->prepare('UPDATE usuarios SET senha_hash = ? WHERE id = ?')->execute([password_hash($pass, PASSWORD_DEFAULT), $id]);
            $pdo->prepare("INSERT INTO configuracoes (chave, valor) VALUES ('admin_env_hash', ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)")->execute([password_hash($pass, PASSWORD_DEFAULT)]);
            $pdo->prepare('DELETE FROM login_tentativas')->execute();
            echo "[setup] senha do painel atualizada pela variável ADMIN_PASSWORD.\n";
        }
    }
}
