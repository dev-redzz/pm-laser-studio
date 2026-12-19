<?php
define('ADMIN_PUBLIC', true);
require __DIR__ . '/_layout.php';

if (admin_user()) redirect(url('admin/'));

$error = '';
$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

function login_attempts(string $ip): int
{
    try {
        return (int)q('SELECT COUNT(*) FROM login_tentativas WHERE ip = ? AND momento > NOW() - INTERVAL 10 MINUTE', [$ip])->fetchColumn();
    } catch (PDOException) {
        return 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (login_attempts($ip) >= 8) {
        $error = 'Muitas tentativas erradas. Aguarde 10 minutos e tente de novo.';
    } else {
        $u = q('SELECT * FROM usuarios WHERE usuario = ?', [trim((string)($_POST['usuario'] ?? ''))])->fetch();
        if ($u && password_verify((string)($_POST['senha'] ?? ''), $u['senha_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $u['id'];
            $_SESSION['admin_seen'] = time();
            try { q('DELETE FROM login_tentativas WHERE ip = ?', [$ip]); } catch (PDOException) {}
            q('UPDATE usuarios SET ultimo_acesso = NOW() WHERE id = ?', [$u['id']]);
            redirect(url('admin/'));
        }
        try { q('INSERT INTO login_tentativas (ip) VALUES (?)', [$ip]); } catch (PDOException) {}
        usleep(600000);
        $error = 'Usuário ou senha incorretos.';
    }
}
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Entrar · Painel PM Laser Studio</title>
<link rel="icon" type="image/png" href="<?= url('assets/img/favicon.png') ?>">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>?v=3">
</head>
<body class="adm-login">
<form method="post" class="login-card">
  <img src="<?= url('assets/img/logo-dark.png') ?>" alt="PM Laser Studio" width="200">
  <h1>Painel administrativo</h1>
  <?php if ($error): ?><div class="adm-alert adm-alert-error"><?= e($error) ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <label class="f"><span>Usuário</span><input type="text" name="usuario" required autofocus autocomplete="username"></label>
  <label class="f"><span>Senha</span><input type="password" name="senha" required autocomplete="current-password"></label>
  <button class="a-btn a-btn-gold a-btn-block" type="submit">Entrar</button>
  <a href="<?= url('') ?>" class="login-back">← Voltar ao site</a>
</form>
</body>
</html>
