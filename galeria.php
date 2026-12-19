<?php
require __DIR__ . '/includes/bootstrap.php';

$works = q('SELECT g.*, c.nome AS categoria_nome, c.slug AS categoria_slug FROM galeria g LEFT JOIN categorias c ON c.id = g.categoria_id ORDER BY g.ordem, g.criado_em DESC')->fetchAll();
$usedCats = [];
foreach ($works as $w) if ($w['categoria_slug']) $usedCats[$w['categoria_slug']] = $w['categoria_nome'];

$active = 'galeria';
$pageTitle = 'Galeria de trabalhos';
$pageDesc = 'Trabalhos de gravação e personalização a laser feitos pela PM Laser Studio: copos, garrafas, placas, chaveiros, presentes e brindes.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div class="wrap">
    <h1>Galeria de trabalhos</h1>
    <p>Peças gravadas no nosso estúdio. Toque em uma foto para ver de perto.</p>
  </div>
</section>

<section class="block block-tight">
  <div class="wrap">
    <?php if ($works): ?>
      <?php if (count($usedCats) > 1): ?>
        <div class="filter" role="group" aria-label="Filtrar por tipo de peça" data-filter=".work-grid">
          <button type="button" aria-pressed="true" data-value="">Todas</button>
          <?php foreach ($usedCats as $slug => $name): ?>
            <button type="button" aria-pressed="false" data-value="<?= e($slug) ?>"><?= e($name) ?></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div class="work-grid work-grid-full">
        <?php foreach ($works as $w): ?>
          <figure class="work" data-cat="<?= e($w['categoria_slug'] ?? '') ?>">
            <a href="<?= e(img($w['imagem'])) ?>" data-lightbox data-caption="<?= e($w['titulo'] . ($w['descricao'] ? '. ' . $w['descricao'] : '')) ?>"><img src="<?= e(img($w['imagem'])) ?>" alt="<?= e($w['titulo']) ?>" loading="lazy"></a>
            <figcaption><?= e($w['titulo']) ?><?php if ($w['categoria_nome']): ?><span><?= e($w['categoria_nome']) ?></span><?php endif; ?></figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty">
        <p>As fotos dos nossos trabalhos vão aparecer aqui. Enquanto isso, veja as peças mais recentes no Instagram.</p>
        <a href="<?= e(instagram_url()) ?>" class="btn btn-dark" target="_blank" rel="noopener"><?= icon('instagram') ?>@<?= e(ltrim(setting('instagram', 'pmlaserstudio'), '@')) ?></a>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
