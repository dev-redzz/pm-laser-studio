<?php
require __DIR__ . '/includes/bootstrap.php';

$catSlug = (string)($_GET['categoria'] ?? '');
$search = trim((string)($_GET['busca'] ?? ''));
$current = null;
foreach (categories() as $c) if ($c['slug'] === $catSlug) $current = $c;

$where = ['p.ativo = 1'];
$params = [];
if ($current) {
    $where[] = 'p.categoria_id = ?';
    $params[] = $current['id'];
}
if ($search !== '') {
    $where[] = '(p.nome LIKE ? OR p.descricao LIKE ? OR p.materiais LIKE ?)';
    array_push($params, "%$search%", "%$search%", "%$search%");
}
$products = q('SELECT p.*, c.nome AS categoria_nome, c.slug AS categoria_slug FROM produtos p LEFT JOIN categorias c ON c.id = p.categoria_id WHERE ' . implode(' AND ', $where) . ' ORDER BY c.ordem, p.ordem, p.nome', $params)->fetchAll();

$active = 'produtos';
$pageTitle = $current ? $current['nome'] : 'Produtos personalizados';
$pageDesc = $current ? ($current['descricao'] ?: setting('meta_descricao')) : 'Catálogo de produtos personalizados a laser: copos, garrafas, chaveiros, placas, presentes e brindes corporativos. Valores sob consulta.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Você está em"><a href="<?= url('') ?>">Início</a><span>/</span><?php if ($current): ?><a href="<?= url('produtos.php') ?>">Produtos</a><span>/</span><b><?= e($current['nome']) ?></b><?php else: ?><b>Produtos</b><?php endif; ?></nav>
    <h1><?= $current ? e($current['nome']) : 'Nossos <em>produtos</em>' ?></h1>
    <p><?= e($current['descricao'] ?? 'Cada peça pode ser personalizada com nome, frase, data, logotipo ou a sua própria arte. Valores sob consulta.') ?></p>
  </div>
</section>

<section class="section section-light catalog">
  <div class="wrap">
    <div class="catalog-bar">
      <nav class="chips" aria-label="Categorias">
        <a href="<?= url('produtos.php') ?>" class="chip <?= !$current ? 'is-active' : '' ?>">Todos</a>
        <?php foreach (categories() as $c): ?>
          <a href="<?= url('produtos.php?categoria=' . urlencode($c['slug'])) ?>" class="chip <?= $current && $current['id'] === $c['id'] ? 'is-active' : '' ?>"><?= e($c['nome']) ?></a>
        <?php endforeach; ?>
      </nav>
      <form class="search" action="<?= url('produtos.php') ?>" method="get" role="search">
        <?php if ($current): ?><input type="hidden" name="categoria" value="<?= e($current['slug']) ?>"><?php endif; ?>
        <input type="search" name="busca" value="<?= e($search) ?>" placeholder="Buscar produto ou material" aria-label="Buscar produto">
        <button type="submit" aria-label="Buscar"><?= icon('zoom') ?></button>
      </form>
    </div>

    <?php if ($products): ?>
      <div class="product-grid">
        <?php foreach ($products as $p) include __DIR__ . '/includes/product-card.php'; ?>
      </div>
    <?php else: ?>
      <div class="empty">
        <?= icon('box') ?>
        <p>Nenhum produto encontrado<?= $search !== '' ? ' para “' . e($search) . '”' : '' ?>. Não achou o que procura? Muitas peças podem ser feitas sob encomenda.</p>
        <a href="<?= e(wa('ideia')) ?>" class="btn btn-gold" target="_blank" rel="noopener"><?= icon('whatsapp') ?>Tenho uma ideia para realizar</a>
      </div>
    <?php endif; ?>

    <aside class="catalog-note reveal">
      <?= icon('idea') ?>
      <div>
        <h2>Não encontrou o que procura?</h2>
        <p>Gravamos em diversos materiais compatíveis. Envie a foto da peça ou descreva a ideia e avaliamos com você.</p>
      </div>
      <a href="<?= e(wa('ideia')) ?>" class="btn btn-dark" target="_blank" rel="noopener"><?= icon('whatsapp') ?>Falar sobre minha ideia</a>
    </aside>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
