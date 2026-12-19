<?php
require __DIR__ . '/_layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = post_int('id');
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $p = q('SELECT imagem FROM produtos WHERE id = ?', [$id])->fetch();
        if ($p) {
            foreach (q('SELECT imagem FROM produto_fotos WHERE produto_id = ?', [$id])->fetchAll(PDO::FETCH_COLUMN) as $f) delete_upload($f);
            delete_upload($p['imagem']);
            q('DELETE FROM produtos WHERE id = ?', [$id]);
            flash('Produto excluído.');
        }
    } elseif ($action === 'toggle_ativo') {
        q('UPDATE produtos SET ativo = 1 - ativo WHERE id = ?', [$id]);
        flash('Visibilidade atualizada.');
    } elseif ($action === 'toggle_destaque') {
        q('UPDATE produtos SET destaque = 1 - destaque WHERE id = ?', [$id]);
        flash('Destaque atualizado.');
    }
    redirect('produtos.php' . (isset($_GET['categoria']) ? '?categoria=' . (int)$_GET['categoria'] : ''));
}

$cat = (int)($_GET['categoria'] ?? 0);
$busca = trim((string)($_GET['busca'] ?? ''));
$where = ['1=1'];
$params = [];
if ($cat) { $where[] = 'p.categoria_id = ?'; $params[] = $cat; }
if ($busca !== '') { $where[] = 'p.nome LIKE ?'; $params[] = "%$busca%"; }
$rows = q('SELECT p.*, c.nome AS categoria_nome, c.slug AS categoria_slug, (SELECT COUNT(*) FROM produto_fotos f WHERE f.produto_id = p.id) AS fotos FROM produtos p LEFT JOIN categorias c ON c.id = p.categoria_id WHERE ' . implode(' AND ', $where) . ' ORDER BY c.ordem, p.ordem, p.nome', $params)->fetchAll();

admin_header('Produtos', 'produtos');
?>
<div class="toolbar">
  <form method="get" class="filters">
    <select name="categoria" onchange="this.form.submit()">
      <option value="0">Todas as categorias</option>
      <?php foreach (categories() as $c): ?><option value="<?= $c['id'] ?>" <?= $cat === $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option><?php endforeach; ?>
    </select>
    <input type="search" name="busca" value="<?= e($busca) ?>" placeholder="Buscar por nome">
  </form>
  <a href="produto.php" class="a-btn a-btn-gold">+ Novo produto</a>
</div>

<section class="card p0">
  <?php if ($rows): ?>
  <table class="tbl">
    <thead><tr><th></th><th>Produto</th><th>Categoria</th><th>Fotos</th><th>Destaque</th><th>Visível</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $p): ?>
      <tr class="<?= $p['ativo'] ? '' : 'is-off' ?>">
        <td class="w-thumb"><img src="<?= e(img($p['imagem'], $p['categoria_slug'])) ?>" alt=""></td>
        <td><strong><?= e($p['nome']) ?></strong><small class="muted d-block"><?= e(mb_strimwidth((string)$p['descricao'], 0, 70, '…', 'UTF-8')) ?></small></td>
        <td><?= e($p['categoria_nome'] ?? '—') ?></td>
        <td><?= ($p['imagem'] ? 1 : 0) + (int)$p['fotos'] ?></td>
        <td>
          <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><input type="hidden" name="action" value="toggle_destaque">
            <button class="switch <?= $p['destaque'] ? 'on' : '' ?>" title="Mostrar em destaque na página inicial"><i></i></button></form>
        </td>
        <td>
          <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><input type="hidden" name="action" value="toggle_ativo">
            <button class="switch <?= $p['ativo'] ? 'on' : '' ?>" title="Exibir no site"><i></i></button></form>
        </td>
        <td class="actions">
          <a href="produto.php?id=<?= $p['id'] ?>" class="a-btn a-btn-sm">Editar</a>
          <form method="post" data-confirm="Excluir “<?= e($p['nome']) ?>” e todas as suas fotos?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><input type="hidden" name="action" value="delete"><button class="a-btn a-btn-sm a-btn-danger">Excluir</button></form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <p class="muted pad">Nenhum produto encontrado.</p>
  <?php endif; ?>
</section>
<?php admin_footer(); ?>
