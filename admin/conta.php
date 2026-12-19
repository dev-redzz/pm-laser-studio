<?php
require __DIR__ . '/_layout.php';

$u = admin_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nome = trim((string)($_POST['nome'] ?? ''));
    $usuario = trim((string)($_POST['usuario'] ?? ''));
    $atual = (string)($_POST['senha_atual'] ?? '');
    $nova = (string)($_POST['senha_nova'] ?? '');
    $conf = (string)($_POST['senha_conf'] ?? '');
    try {
        if (!password_verify($atual, $u['senha_hash'])) throw new RuntimeException('Senha atual incorreta.');
        if (mb_strlen($nome) < 2 || !preg_match('/^[a-zA-Z0-9._-]{3,60}$/', $usuario)) throw new RuntimeException('Nome ou usuário inválido (usuário: letras, números, ponto, hífen; mínimo 3).');
        if (q('SELECT id FROM usuarios WHERE usuario = ? AND id <> ?', [$usuario, $u['id']])->fetch()) throw new RuntimeException('Este usuário já existe.');
        $hash = $u['senha_hash'];
        if ($nova !== '') {
            if (strlen($nova) < 8) throw new RuntimeException('A nova senha precisa ter pelo menos 8 caracteres.');
            if ($nova !== $conf) throw new RuntimeException('A confirmação não confere com a nova senha.');
            $hash = password_hash($nova, PASSWORD_DEFAULT);
        }
        q('UPDATE usuarios SET nome = ?, usuario = ?, senha_hash = ? WHERE id = ?', [$nome, $usuario, $hash, $u['id']]);
        session_regenerate_id(true);
        flash('Dados da conta atualizados.');
    } catch (RuntimeException $ex) {
        flash($ex->getMessage(), 'error');
    }
    redirect('conta.php');
}

admin_header('Minha conta', 'conta');
?>
<form method="post" class="card narrow">
  <?= csrf_field() ?>
  <label class="f"><span>Nome</span><input type="text" name="nome" value="<?= e($u['nome']) ?>" required></label>
  <label class="f"><span>Usuário de acesso</span><input type="text" name="usuario" value="<?= e($u['usuario']) ?>" required autocomplete="username"></label>
  <h2 class="mt">Alterar senha</h2>
  <label class="f"><span>Nova senha <small>(deixe em branco para manter)</small></span><input type="password" name="senha_nova" minlength="8" autocomplete="new-password"></label>
  <label class="f"><span>Confirmar nova senha</span><input type="password" name="senha_conf" autocomplete="new-password"></label>
  <label class="f"><span>Senha atual *</span><input type="password" name="senha_atual" required autocomplete="current-password"></label>
  <button class="a-btn a-btn-gold">Salvar</button>
</form>
<?php admin_footer(); ?>
