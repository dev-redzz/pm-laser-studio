<?php
require __DIR__ . '/_layout.php';

$s = q('SELECT id, arquivo FROM solicitacoes WHERE id = ?', [(int)($_GET['id'] ?? 0)])->fetch();
$path = $s && $s['arquivo'] && !str_contains($s['arquivo'], '..') ? ROOT . '/uploads/' . $s['arquivo'] : null;
if (!$path || !is_file($path)) {
    http_response_code(404);
    exit('Arquivo não encontrado.');
}
$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
$types = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'pdf' => 'application/pdf'];
header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
header('Content-Length: ' . filesize($path));
header('Content-Disposition: ' . (isset($_GET['download']) ? 'attachment' : 'inline') . '; filename="solicitacao-' . $s['id'] . '.' . $ext . '"');
header('Cache-Control: private, max-age=3600');
readfile($path);
