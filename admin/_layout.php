<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

function admin_user(): ?array
{
    if (empty($_SESSION['admin_id'])) return null;
    if (time() - ($_SESSION['admin_seen'] ?? 0) > 7200) {
        unset($_SESSION['admin_id']);
        return null;
    }
    $_SESSION['admin_seen'] = time();
    static $u = null;
    return $u ??= q('SELECT id, nome, usuario, senha_hash FROM usuarios WHERE id = ?', [$_SESSION['admin_id']])->fetch() ?: null;
}

if (!defined('ADMIN_PUBLIC') && !admin_user()) redirect(url('admin/login.php'));

function admin_header(string $title, string $active = ''): void
{
    $u = admin_user();
    $novas = (int)q("SELECT COUNT(*) FROM solicitacoes WHERE status = 'nova'")->fetchColumn();
    $menu = [
        'painel' => ['Painel', 'index.php', 'target'],
        'solicitacoes' => ['Solicitações', 'solicitacoes.php', 'receipt'],
        'categorias' => ['O que gravamos', 'categorias.php', 'layers'],
        'galeria' => ['Galeria', 'galeria.php', 'image'],
        'conteudo' => ['Textos do site', 'conteudo.php', 'pen'],
        'configuracoes' => ['Contato e WhatsApp', 'configuracoes.php', 'whatsapp'],
        'conta' => ['Minha conta', 'conta.php', 'user'],
    ];
    $flash = flash();
    ?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> · Painel PM Laser Studio</title>
<link rel="icon" type="image/png" href="<?= url('assets/img/favicon.png') ?>">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>?v=1">
</head>
<body class="adm">
<aside class="adm-side" id="adm-side">
  <a href="<?= url('admin/') ?>" class="adm-brand"><img src="<?= url('assets/img/logo-dark-mark.png') ?>" alt=""><span>PM LASER<small>Painel administrativo</small></span></a>
  <nav>
    <?php foreach ($menu as $k => [$label, $href, $ic]): ?>
      <a href="<?= url('admin/' . $href) ?>" class="<?= $active === $k ? 'is-active' : '' ?>"><?= icon($ic) ?><span><?= $label ?></span><?php if ($k === 'solicitacoes' && $novas): ?><b class="badge"><?= $novas ?></b><?php endif; ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="adm-side-foot">
    <a href="<?= url('') ?>" target="_blank"><?= icon('arrow-right') ?><span>Ver site</span></a>
    <form method="post" action="<?= url('admin/logout.php') ?>"><?= csrf_field() ?><button type="submit"><?= icon('x') ?><span>Sair</span></button></form>
  </div>
</aside>
<div class="adm-main">
  <header class="adm-top">
    <button class="adm-menu" onclick="document.body.classList.toggle('side-open')" aria-label="Menu"><span></span><span></span><span></span></button>
    <h1><?= e($title) ?></h1>
    <span class="adm-user"><?= icon('user') ?><?= e($u['nome'] ?? '') ?></span>
  </header>
  <div class="adm-content">
  <?php if ($flash): ?><div class="adm-alert adm-alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>
<?php
}

function admin_footer(): void
{
    ?>
  </div>
</div>
<script>
document.querySelectorAll('[data-confirm]').forEach(function(el){el.addEventListener('submit',function(e){if(!confirm(el.dataset.confirm))e.preventDefault()})});
document.querySelectorAll('input[type=file][data-preview]').forEach(function(inp){inp.addEventListener('change',function(){var t=document.querySelector(inp.dataset.preview);if(t&&inp.files[0]){t.src=URL.createObjectURL(inp.files[0]);t.hidden=false}})});
</script>
</body>
</html>
<?php
}

const STATUS = ['nova' => 'Nova', 'em_andamento' => 'Em andamento', 'concluida' => 'Concluída', 'cancelada' => 'Cancelada'];

function status_badge(string $s): string
{
    return '<span class="pill pill-' . e($s) . '">' . e(STATUS[$s] ?? $s) . '</span>';
}

function post_int(string $k): int
{
    return (int)($_POST[$k] ?? 0);
}
