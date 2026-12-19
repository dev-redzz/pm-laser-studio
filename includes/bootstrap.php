<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
$CONFIG = require ROOT . '/config.php';
require __DIR__ . '/icons.php';

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => is_https(),
]);
session_name('pmlaser');
session_start();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

function base_url(): string
{
    static $base = null;
    global $CONFIG;
    if ($base !== null) return $base;
    if ($CONFIG['base_url'] !== null) return $base = rtrim($CONFIG['base_url'], '/');
    $root = str_replace('\\', '/', (string)realpath(ROOT));
    $doc = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $base = ($doc !== '' && stripos($root, $doc) === 0) ? rtrim(substr($root, strlen($doc)), '/') : '';
    return $base;
}

function site_url(string $path = ''): string
{
    global $CONFIG;
    $root = $CONFIG['site_url'] ?: (is_https() ? 'https' : 'http') . '://' . preg_replace('/[^a-zA-Z0-9.:-]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost') . base_url();
    return rtrim($root, '/') . '/' . ltrim($path, '/');
}

function url(string $path = ''): string
{
    return base_url() . '/' . ltrim($path, '/');
}

function db(): PDO
{
    static $pdo = null;
    global $CONFIG;
    if ($pdo) return $pdo;
    $c = $CONFIG['db'];
    try {
        $pdo = new PDO(
            "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset=utf8mb4",
            $c['user'],
            $c['pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    } catch (PDOException $ex) {
        http_response_code(500);
        exit('<p style="font-family:sans-serif;padding:2rem">Não foi possível conectar ao banco de dados. Verifique o arquivo <b>config.php</b> e se o banco <b>' . htmlspecialchars($c['name']) . '</b> foi importado (database.sql).</p>');
    }
    return $pdo;
}

function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function setting(string $key, string $default = ''): string
{
    static $all = null;
    if ($all === null) {
        $all = [];
        foreach (q('SELECT chave, valor FROM configuracoes')->fetchAll() as $r) $all[$r['chave']] = (string)$r['valor'];
    }
    return ($all[$key] ?? '') !== '' ? $all[$key] : $default;
}

function save_setting(string $key, string $value): void
{
    q('INSERT INTO configuracoes (chave, valor) VALUES (?, ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)', [$key, $value]);
}

function digits(string $s): string
{
    return preg_replace('/\D+/', '', $s);
}

function wa_number(): string
{
    $n = digits(setting('whatsapp'));
    if ($n !== '' && strlen($n) <= 11) $n = '55' . $n;
    return $n;
}

function wa_link(string $message): string
{
    return 'https://wa.me/' . wa_number() . '?text=' . rawurlencode($message);
}

function wa_msg(string $type, array $vars = []): string
{
    $defaults = [
        'orcamento' => 'Olá, PM Laser Studio! Gostaria de solicitar um orçamento.',
        'produto' => 'Olá, PM Laser Studio! Tenho interesse no produto *{produto}* ({categoria}) e gostaria de solicitar um orçamento.',
        'personalizar' => 'Olá! Quero personalizar o produto *{produto}*. Posso enviar minha arte ou ideia por aqui?',
        'ideia' => 'Olá, PM Laser Studio! Tenho uma ideia para realizar e gostaria de conversar sobre a personalização.',
        'atendente' => 'Olá! Gostaria de falar com um atendente da PM Laser Studio.',
    ];
    $text = setting('msg_' . $type, $defaults[$type] ?? $defaults['orcamento']);
    foreach ($vars as $k => $v) $text = str_replace('{' . $k . '}', (string)$v, $text);
    return preg_replace('/\s*\(\s*\)/', '', str_replace(['{produto}', '{categoria}'], '', $text));
}

function wa(string $type, array $vars = []): string
{
    return wa_link(wa_msg($type, $vars));
}

function slugify(string $s): string
{
    $s = mb_strtolower(trim($s), 'UTF-8');
    $s = strtr($s, ['á'=>'a','à'=>'a','â'=>'a','ã'=>'a','ä'=>'a','é'=>'e','ê'=>'e','è'=>'e','í'=>'i','ì'=>'i','ó'=>'o','ô'=>'o','õ'=>'o','ò'=>'o','ú'=>'u','ù'=>'u','ü'=>'u','ç'=>'c','ñ'=>'n']);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-') ?: 'item';
}

function unique_slug(string $table, string $name, int $ignoreId = 0): string
{
    $base = slugify($name);
    $slug = $base;
    $i = 2;
    while (q("SELECT id FROM {$table} WHERE slug = ? AND id <> ?", [$slug, $ignoreId])->fetch()) $slug = $base . '-' . $i++;
    return $slug;
}

function img(?string $path, ?string $placeholder = 'padrao'): string
{
    if ($path) return url('uploads/' . $path);
    $file = 'assets/img/placeholders/' . ($placeholder ?: 'padrao') . '.svg';
    return url(is_file(ROOT . '/' . $file) ? $file : 'assets/img/placeholders/padrao.svg');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_check(): void
{
    if (!hash_equals(csrf_token(), (string)($_POST['csrf'] ?? ''))) {
        http_response_code(419);
        exit('Sessão expirada. Volte e tente novamente.');
    }
}

function flash(?string $msg = null, string $type = 'ok'): ?array
{
    if ($msg !== null) {
        $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

function upload_file(array $file, string $folder, array $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp']): ?string
{
    global $CONFIG;
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Falha no envio do arquivo.');
    if ($file['size'] > $CONFIG['upload_max_mb'] * 1024 * 1024) throw new RuntimeException('Arquivo maior que ' . $CONFIG['upload_max_mb'] . ' MB.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime])) throw new RuntimeException('Formato não permitido. Use: ' . strtoupper(implode(', ', array_unique($allowed))) . '.');
    if (str_starts_with($mime, 'image/') && !@getimagesize($file['tmp_name'])) throw new RuntimeException('Imagem inválida.');
    $dir = ROOT . '/uploads/' . $folder;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) throw new RuntimeException('Não foi possível salvar o arquivo.');
    return $folder . '/' . $name;
}

function files_array(array $f): array
{
    $out = [];
    if (!isset($f['name']) || !is_array($f['name'])) return $out;
    foreach ($f['name'] as $i => $n) {
        $out[] = ['name' => $n, 'type' => $f['type'][$i], 'tmp_name' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]];
    }
    return $out;
}

function delete_upload(?string $path): void
{
    if (!$path || str_contains($path, '..')) return;
    $full = ROOT . '/uploads/' . $path;
    if (is_file($full)) @unlink($full);
}

function categories(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = q('SELECT c.*, (SELECT COUNT(*) FROM produtos p WHERE p.categoria_id = c.id AND p.ativo = 1) AS total FROM categorias c ORDER BY c.ordem, c.nome')->fetchAll();
    }
    return $cache;
}

function nl2p(string $text): string
{
    $parts = preg_split('/\n\s*\n/', trim($text));
    return implode('', array_map(fn($p) => '<p>' . nl2br(e(trim($p))) . '</p>', array_filter($parts)));
}

function instagram_url(): string
{
    return 'https://instagram.com/' . ltrim(setting('instagram', 'pmlaserstudio'), '@');
}
