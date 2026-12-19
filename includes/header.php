<?php
$pageTitle = $pageTitle ?? '';
$pageDesc = $pageDesc ?? setting('meta_descricao');
$active = $active ?? '';
$empresa = setting('empresa', 'PM Laser Studio');
$fullTitle = $pageTitle ? $pageTitle . ' | ' . $empresa : $empresa . ' | Gravação e personalização a laser';
$canonical = site_url(substr(strtok($_SERVER['REQUEST_URI'] ?? '/', '#'), strlen(base_url())));
$nav = [
    'gravamos' => ['O que gravamos', url('#gravamos')],
    'como' => ['Como funciona', url('#como-funciona')],
    'galeria' => ['Galeria', url('galeria.php')],
    'contato' => ['Orçamento', url('orcamento.php')],
];
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="theme-color" content="#000000">
<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="<?= e($empresa) ?>">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:image" content="<?= e(site_url('assets/img/logo.png')) ?>">
<link rel="icon" type="image/png" href="<?= url('assets/img/favicon.png') ?>">
<link rel="preload" href="<?= url('assets/fonts/archivo.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>?v=3">
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'LocalBusiness',
    'name' => $empresa,
    'description' => setting('meta_descricao'),
    'image' => site_url('assets/img/logo.png'),
    'telephone' => setting('telefone') ?: setting('whatsapp'),
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => setting('endereco'), 'addressLocality' => setting('cidade'), 'addressCountry' => 'BR'],
    'sameAs' => [instagram_url()],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body class="<?= e($bodyClass ?? '') ?>">
<a class="skip" href="#conteudo">Pular para o conteúdo</a>
<header class="site-header">
  <div class="wrap header-inner">
    <a href="<?= url('') ?>" class="brand" aria-label="<?= e($empresa) ?>, página inicial">
      <img src="<?= url('assets/img/logo-dark-mark.png') ?>" alt="" width="52" height="33">
      <span>PM Laser Studio</span>
    </a>
    <nav class="main-nav" id="menu" aria-label="Menu principal">
      <?php foreach ($nav as $key => [$label, $href]): ?>
        <a href="<?= $href ?>"<?= $active === $key ? ' aria-current="page"' : '' ?>><?= $label ?></a>
      <?php endforeach; ?>
      <a href="<?= e(wa('orcamento')) ?>" class="nav-wa" target="_blank" rel="noopener"><?= icon('whatsapp') ?>WhatsApp</a>
    </nav>
    <button class="menu-toggle" aria-controls="menu" aria-expanded="false">Menu</button>
  </div>
</header>
<main id="conteudo">
