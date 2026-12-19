<?php
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
$site = rtrim(site_url(), '/');
$urls = ['/', '/produtos.php', '/galeria.php', '/orcamento.php'];
foreach (categories() as $c) $urls[] = '/produtos.php?categoria=' . rawurlencode($c['slug']);
foreach (q('SELECT slug FROM produtos WHERE ativo = 1')->fetchAll(PDO::FETCH_COLUMN) as $s) $urls[] = '/produto.php?p=' . rawurlencode($s);
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach ($urls as $u) echo '<url><loc>' . e($site . $u) . '</loc></url>';
echo '</urlset>';
