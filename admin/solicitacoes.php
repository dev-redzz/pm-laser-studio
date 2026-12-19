<?php
require __DIR__ . '/_layout.php';

$tipos = ['orcamento' => 'Orçamento', 'personalizar' => 'Personalizar produto', 'ideia' => 'Ideia própria', 'corporativo' => 'Empresa / brindes'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = post_int('id');
    if (($_POST['action'] ?? '') === 'delete') {
        $s = q('SELECT arquivo FROM solicitacoes WHERE id = ?', [$id])->fetch();
        if ($s) {
            delete_upload($s['arquivo']);
            q('DELETE FROM solicitacoes WHERE id = ?', [$id]);
            flash("Solicitação #$id excluída.");
        }
        redirect('solicitacoes.php');
    }
    $status = array_key_exists($_POST['status'] ?? '', STATUS) ? $_POST['status'] : 'nova';
    q('UPDATE solicitacoes SET status = ?, observacao = ? WHERE id = ?', [$status, trim((string)($_POST['observacao'] ?? '')) ?: null, $id]);
    flash('Solicitação atualizada.');
    redirect('solicitacoes.php?ver=' . $id);
}

$ver = (int)($_GET['ver'] ?? 0);
if ($ver && ($s = q('SELECT * FROM solicitacoes WHERE id = ?', [$ver])->fetch())) {
    $clientWa = digits($s['whatsapp']);
    if (strlen($clientWa) <= 11) $clientWa = '55' . $clientWa;
    $reply = 'https://wa.me/' . $clientWa . '?text=' . rawurlencode('Olá, ' . strtok($s['nome'], ' ') . '! Aqui é da PM Laser Studio, sobre a sua solicitação nº ' . $s['id'] . '.');
    $isImage = $s['arquivo'] && preg_match('/\.(jpe?g|png|webp)$/i', $s['arquivo']);
    admin_header('Solicitação #' . $s['id'], 'solicitacoes');
    ?>
    <a href="solicitacoes.php" class="a-link back">← Todas as solicitações</a>
    <div class="adm-cols">
      <section class="card">
        <div class="card-head"><h2><?= e($s['nome']) ?></h2><?= status_badge($s['status']) ?></div>
        <dl class="dl">
          <dt>Recebida em</dt><dd><?= date('d/m/Y \à\s H:i', strtotime($s['criado_em'])) ?></dd>
          <dt>Tipo</dt><dd><?= e($tipos[$s['tipo']] ?? $s['tipo']) ?></dd>
          <dt>WhatsApp</dt><dd><?= e($s['whatsapp']) ?></dd>
          <?php if ($s['email']): ?><dt>E-mail</dt><dd><a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a></dd><?php endif; ?>
          <dt>Produto</dt><dd><?= e($s['produto_nome'] ?: 'Não informado') ?></dd>
          <?php if ($s['quantidade']): ?><dt>Quantidade</dt><dd><?= e($s['quantidade']) ?></dd><?php endif; ?>
          <?php if ($s['prazo']): ?><dt>Prazo desejado</dt><dd><?= e($s['prazo']) ?></dd><?php endif; ?>
          <dt>Mensagem</dt><dd><?= $s['mensagem'] ? nl2br(e($s['mensagem'])) : '—' ?></dd>
          <?php if ($s['arquivo']): ?>
            <dt>Arte enviada</dt>
            <dd><?php if ($isImage): ?><a href="arquivo.php?id=<?= $s['id'] ?>" target="_blank"><img src="arquivo.php?id=<?= $s['id'] ?>" alt="Arte enviada" class="art-prev"></a><?php endif; ?>
              <a href="arquivo.php?id=<?= $s['id'] ?>&download=1" class="a-link">Baixar arquivo</a></dd>
          <?php endif; ?>
        </dl>
        <a href="<?= e($reply) ?>" target="_blank" rel="noopener" class="a-btn a-btn-wa"><?= icon('whatsapp') ?>Responder no WhatsApp</a>
      </section>
      <section class="card">
        <h2>Acompanhamento</h2>
        <form method="post">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= $s['id'] ?>">
          <label class="f"><span>Status</span><select name="status"><?php foreach (STATUS as $k => $l): ?><option value="<?= $k ?>" <?= $s['status'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
          <label class="f"><span>Anotações internas</span><textarea name="observacao" rows="6" placeholder="Valor passado, prazo combinado, detalhes da arte..."><?= e($s['observacao']) ?></textarea></label>
          <button class="a-btn a-btn-gold">Salvar</button>
        </form>
        <form method="post" data-confirm="Excluir esta solicitação definitivamente?" class="mt">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= $s['id'] ?>"><input type="hidden" name="action" value="delete">
          <button class="a-btn a-btn-sm a-btn-danger">Excluir solicitação</button>
        </form>
      </section>
    </div>
    <?php
    admin_footer();
    exit;
}

$status = array_key_exists($_GET['status'] ?? '', STATUS) ? $_GET['status'] : '';
$busca = trim((string)($_GET['busca'] ?? ''));
$where = ['1=1'];
$params = [];
if ($status) { $where[] = 'status = ?'; $params[] = $status; }
if ($busca !== '') { $where[] = '(nome LIKE ? OR whatsapp LIKE ? OR produto_nome LIKE ?)'; array_push($params, "%$busca%", "%$busca%", "%$busca%"); }
$page = max(1, (int)($_GET['pagina'] ?? 1));
$total = (int)q('SELECT COUNT(*) FROM solicitacoes WHERE ' . implode(' AND ', $where), $params)->fetchColumn();
$pages = max(1, (int)ceil($total / 25));
$rows = q('SELECT * FROM solicitacoes WHERE ' . implode(' AND ', $where) . ' ORDER BY criado_em DESC LIMIT 25 OFFSET ' . (($page - 1) * 25), $params)->fetchAll();
$counts = q('SELECT status, COUNT(*) n FROM solicitacoes GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);

admin_header('Solicitações de orçamento', 'solicitacoes');
?>
<div class="toolbar">
  <nav class="tabs">
    <a href="solicitacoes.php" class="<?= !$status ? 'is-active' : '' ?>">Todas <small><?= array_sum($counts) ?></small></a>
    <?php foreach (STATUS as $k => $l): ?><a href="?status=<?= $k ?>" class="<?= $status === $k ? 'is-active' : '' ?>"><?= $l ?> <small><?= (int)($counts[$k] ?? 0) ?></small></a><?php endforeach; ?>
  </nav>
  <form method="get" class="filters"><?php if ($status): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?><input type="search" name="busca" value="<?= e($busca) ?>" placeholder="Nome, WhatsApp ou produto"></form>
</div>
<section class="card p0">
  <?php if ($rows): ?>
    <table class="tbl">
      <thead><tr><th>Nº</th><th>Cliente</th><th>WhatsApp</th><th>Tipo</th><th>Produto</th><th>Status</th><th>Recebida</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $s): ?>
        <tr class="clickable <?= $s['status'] === 'nova' ? 'is-new' : '' ?>" onclick="location.href='?ver=<?= $s['id'] ?>'">
          <td>#<?= $s['id'] ?></td>
          <td><strong><?= e($s['nome']) ?></strong><?= $s['arquivo'] ? ' <span title="Enviou arte">📎</span>' : '' ?></td>
          <td><?= e($s['whatsapp']) ?></td>
          <td><?= e($tipos[$s['tipo']] ?? $s['tipo']) ?></td>
          <td><?= e($s['produto_nome'] ?: '—') ?></td>
          <td><?= status_badge($s['status']) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($s['criado_em'])) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="muted pad">Nenhuma solicitação encontrada.</p>
  <?php endif; ?>
</section>
<?php if ($pages > 1): ?>
  <nav class="pager"><?php for ($i = 1; $i <= $pages; $i++): ?><a href="?<?= e(http_build_query(['status' => $status, 'busca' => $busca, 'pagina' => $i])) ?>" class="<?= $i === $page ? 'is-active' : '' ?>"><?= $i ?></a><?php endfor; ?></nav>
<?php endif; ?>
<?php admin_footer(); ?>
