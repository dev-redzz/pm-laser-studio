<?php
require __DIR__ . '/_layout.php';

$stats = [
    ['Novas solicitações', (int)q("SELECT COUNT(*) FROM solicitacoes WHERE status = 'nova'")->fetchColumn(), 'solicitacoes.php?status=nova', 'receipt'],
    ['Em andamento', (int)q("SELECT COUNT(*) FROM solicitacoes WHERE status = 'em_andamento'")->fetchColumn(), 'solicitacoes.php?status=em_andamento', 'clock'],
    ['Produtos ativos', (int)q('SELECT COUNT(*) FROM produtos WHERE ativo = 1')->fetchColumn(), 'produtos.php', 'box'],
    ['Fotos na galeria', (int)q('SELECT COUNT(*) FROM galeria')->fetchColumn(), 'galeria.php', 'image'],
];
$latest = q('SELECT * FROM solicitacoes ORDER BY criado_em DESC LIMIT 6')->fetchAll();
$noPhoto = (int)q('SELECT COUNT(*) FROM produtos WHERE ativo = 1 AND imagem IS NULL')->fetchColumn();
$u = admin_user();

admin_header('Painel', 'painel');
?>
<?php if (!wa_number()): ?>
  <div class="adm-alert adm-alert-warn">O número de WhatsApp ainda não foi cadastrado — os botões do site não vão funcionar. <a href="configuracoes.php">Cadastrar agora</a></div>
<?php endif; ?>
<?php if (password_verify('pmlaser@2026', $u['senha_hash'])): ?>
  <div class="adm-alert adm-alert-warn">Você está usando a senha padrão de instalação. <a href="conta.php">Altere sua senha</a></div>
<?php endif; ?>

<div class="stat-grid">
  <?php foreach ($stats as [$label, $n, $href, $ic]): ?>
    <a href="<?= $href ?>" class="stat"><?= icon($ic) ?><strong><?= $n ?></strong><span><?= $label ?></span></a>
  <?php endforeach; ?>
</div>

<div class="adm-cols">
  <section class="card">
    <div class="card-head"><h2>Últimas solicitações</h2><a href="solicitacoes.php" class="a-link">Ver todas</a></div>
    <?php if ($latest): ?>
      <table class="tbl">
        <thead><tr><th>Nº</th><th>Cliente</th><th>Produto</th><th>Status</th><th>Data</th></tr></thead>
        <tbody>
        <?php foreach ($latest as $s): ?>
          <tr onclick="location.href='solicitacoes.php?ver=<?= $s['id'] ?>'" class="clickable">
            <td>#<?= $s['id'] ?></td>
            <td><?= e($s['nome']) ?></td>
            <td><?= e($s['produto_nome'] ?: '—') ?></td>
            <td><?= status_badge($s['status']) ?></td>
            <td><?= date('d/m H:i', strtotime($s['criado_em'])) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="muted">Nenhuma solicitação recebida ainda. Elas aparecem aqui quando um cliente preenche o formulário de orçamento.</p>
    <?php endif; ?>
  </section>
  <section class="card">
    <div class="card-head"><h2>Atalhos</h2></div>
    <div class="quick">
      <a href="produto.php"><?= icon('box') ?>Novo produto</a>
      <a href="galeria.php"><?= icon('upload') ?>Enviar fotos para a galeria</a>
      <a href="conteudo.php"><?= icon('pen') ?>Editar textos da página inicial</a>
      <a href="configuracoes.php"><?= icon('whatsapp') ?>WhatsApp e contato</a>
    </div>
    <?php if ($noPhoto): ?><p class="muted small"><?= $noPhoto ?> produto(s) ativo(s) ainda usam a ilustração padrão. Adicione fotos reais para valorizar o catálogo.</p><?php endif; ?>
  </section>
</div>
<?php admin_footer(); ?>
