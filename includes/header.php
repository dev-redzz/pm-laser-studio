<?php
$pageTitle = $pageTitle ?? '';
$pageDesc = $pageDesc ?? setting('meta_descricao');
$active = $active ?? '';
$empresa = setting('empresa', 'PM Laser Studio');
$fullTitle = $pageTitle ? $pageTitle . ' | ' . $empresa : $empresa . ' — Gravação e Personalização a Laser';
$canonical = site_url(substr(strtok($_SERVER['REQUEST_URI'] ?? '/', '#'), strlen(base_url())));
$nav = [
    'inicio' => ['Início', url('')],
    'produtos' => ['Produtos', url('produtos.php')],
    'galeria' => ['Galeria', url('galeria.php')],
    'como' => ['Como funciona', url('#como-funciona')],
    'contato' => ['Contato', url('orcamento.php')],
];
?><!DOCTYPE html>
<html lang="pt-BR" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="theme-color" content="#0b0b0c">
<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="<?= e($empresa) ?>">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:image" content="<?= e(site_url('assets/img/logo.png')) ?>">
<link rel="icon" type="image/png" href="<?= url('assets/img/favicon.png') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@1,500;1,600&family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>?v=1">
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
<header class="site-header" id="topo">
  <div class="wrap header-inner">
    <a href="<?= url('') ?>" class="brand" aria-label="<?= e($empresa) ?> — início">
      <img src="<?= url('assets/img/logo-dark-mark.png') ?>" alt="" width="56" height="36">
      <span class="brand-text"><strong>PM LASER STUDIO</strong><small><?= e(setting('slogan', 'Personalizados a Laser')) ?></small></span>
    </a>
    <nav class="main-nav" id="menu" aria-label="Menu principal">
      <?php foreach ($nav as $key => [$label, $href]): ?>
        <a href="<?= $href ?>" class="<?= $active === $key ? 'is-active' : '' ?>"><?= $label ?></a>
      <?php endforeach; ?>
      <a href="<?= e(wa('orcamento')) ?>" class="btn btn-outline btn-sm nav-cta" target="_blank" rel="noopener"><?= icon('whatsapp') ?>Solicitar orçamento</a>
    </nav>
    <button class="menu-toggle" aria-controls="menu" aria-expanded="false" aria-label="Abrir menu"><span></span><span></span></button>
  </div>
</header>
<main>
