<?php
require __DIR__ . '/includes/bootstrap.php';

$p = q('SELECT p.*, c.nome AS categoria_nome, c.slug AS categoria_slug FROM produtos p LEFT JOIN categorias c ON c.id = p.categoria_id WHERE p.slug = ? AND p.ativo = 1', [(string)($_GET['p'] ?? '')])->fetch();
if (!$p) {
    http_response_code(404);
    $pageTitle = 'Produto não encontrado';
    require __DIR__ . '/includes/header.php';
    echo '<section class="page-hero"><div class="wrap"><h1>Produto não encontrado</h1><p>Ele pode ter sido removido ou renomeado.</p><a class="btn btn-gold" href="' . url('produtos.php') . '">Ver catálogo</a></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$photos = q('SELECT imagem FROM produto_fotos WHERE produto_id = ? ORDER BY ordem, id', [$p['id']])->fetchAll(PDO::FETCH_COLUMN);
$images = array_values(array_filter(array_merge([$p['imagem']], $photos)));
$related = q('SELECT p.*, c.nome AS categoria_nome, c.slug AS categoria_slug FROM produtos p LEFT JOIN categorias c ON c.id = p.categoria_id WHERE p.ativo = 1 AND p.categoria_id <=> ? AND p.id <> ? ORDER BY p.ordem LIMIT 4', [$p['categoria_id'], $p['id']])->fetchAll();
$vars = ['produto' => $p['nome'], 'categoria' => $p['categoria_nome'] ?? ''];

$active = 'produtos';
$pageTitle = $p['nome'];
$pageDesc = mb_strimwidth((string)$p['descricao'], 0, 155, '…', 'UTF-8');
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero page-hero-sm">
  <div class="wrap">
    <nav class="crumbs" aria-label="Você está em"><a href="<?= url('') ?>">Início</a><span>/</span><a href="<?= url('produtos.php') ?>">Produtos</a><?php if ($p['categoria_slug']): ?><span>/</span><a href="<?= url('produtos.php?categoria=' . urlencode($p['categoria_slug'])) ?>"><?= e($p['categoria_nome']) ?></a><?php endif; ?></nav>
  </div>
</section>

<section class="section section-light product-detail">
  <div class="wrap detail-grid">
    <div class="detail-gallery">
      <a href="<?= e(img($images[0] ?? null, $p['categoria_slug'])) ?>" class="detail-main" data-lightbox data-caption="<?= e($p['nome']) ?>" data-group="produto">
        <img src="<?= e(img($images[0] ?? null, $p['categoria_slug'])) ?>" alt="<?= e($p['nome']) ?>" id="detail-main-img" width="600" height="450">
        <span class="zoom-hint"><?= icon('zoom') ?>Ampliar</span>
      </a>
      <?php if (count($images) > 1): ?>
        <div class="detail-thumbs">
          <?php foreach ($images as $i => $im): ?>
            <button type="button" class="thumb <?= $i === 0 ? 'is-active' : '' ?>" data-src="<?= e(img($im)) ?>"><img src="<?= e(img($im)) ?>" alt="<?= e($p['nome']) ?> — foto <?= $i + 1 ?>" loading="lazy"></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div class="detail-info">
      <?php if ($p['categoria_nome']): ?><p class="eyebrow"><?= e($p['categoria_nome']) ?></p><?php endif; ?>
      <h1><?= e($p['nome']) ?></h1>
      <div class="prose"><?= nl2p((string)$p['descricao']) ?></div>
      <dl class="specs">
        <?php if ($p['personalizacao']): ?><div><dt><?= icon('pen') ?>Personalização</dt><dd><?= nl2br(e($p['personalizacao'])) ?></dd></div><?php endif; ?>
        <?php if ($p['materiais']): ?><div><dt><?= icon('layers') ?>Materiais</dt><dd><?= e($p['materiais']) ?></dd></div><?php endif; ?>
        <div><dt><?= icon('receipt') ?>Valor</dt><dd>Sob consulta — varia conforme modelo, quantidade e arte.</dd></div>
      </dl>
      <div class="detail-actions">
        <a href="<?= e(wa('produto', $vars)) ?>" class="btn btn-gold" target="_blank" rel="noopener"><?= icon('whatsapp') ?>Solicitar orçamento</a>
        <a href="<?= e(wa('personalizar', $vars)) ?>" class="btn btn-dark" target="_blank" rel="noopener"><?= icon('pen') ?>Personalizar meu produto</a>
      </div>
      <a href="<?= url('orcamento.php?produto=' . urlencode($p['slug'])) ?>" class="btn-link">Prefere enviar a arte por formulário?<?= icon('arrow-right') ?></a>
    </div>
  </div>
</section>

<?php if ($related): ?>
<section class="section section-light pt-0">
  <div class="wrap">
    <div class="sub-head"><h3>Você também pode gostar</h3><a href="<?= url('produtos.php') ?>" class="btn-link">Ver catálogo<?= icon('arrow-right') ?></a></div>
    <div class="product-grid">
      <?php foreach ($related as $p) include __DIR__ . '/includes/product-card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
