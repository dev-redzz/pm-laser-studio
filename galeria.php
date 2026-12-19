<?php
require __DIR__ . '/includes/bootstrap.php';

$works = q('SELECT g.*, c.nome AS categoria_nome, c.slug AS categoria_slug FROM galeria g LEFT JOIN categorias c ON c.id = g.categoria_id ORDER BY g.ordem, g.criado_em DESC')->fetchAll();
$usedCats = [];
foreach ($works as $w) if ($w['categoria_slug']) $usedCats[$w['categoria_slug']] = $w['categoria_nome'];

$active = 'galeria';
$pageTitle = 'Galeria de trabalhos';
$pageDesc = 'Veja trabalhos de gravação e personalização a laser realizados pela PM Laser Studio: copos, garrafas, placas, chaveiros, presentes e brindes.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Você está em"><a href="<?= url('') ?>">Início</a><span>/</span><b>Galeria</b></nav>
    <h1>Galeria de <em>trabalhos</em></h1>
    <p>Peças reais, gravadas no nosso estúdio. Toque em uma imagem para ver os detalhes de perto.</p>
  </div>
</section>

<section class="section section-light">
  <div class="wrap">
    <?php if ($works): ?>
      <?php if (count($usedCats) > 1): ?>
        <nav class="chips chips-center" aria-label="Filtrar galeria" data-filter=".masonry">
          <button type="button" class="chip is-active" data-value="">Todos</button>
          <?php foreach ($usedCats as $slug => $name): ?>
            <button type="button" class="chip" data-value="<?= e($slug) ?>"><?= e($name) ?></button>
          <?php endforeach; ?>
        </nav>
      <?php endif; ?>
      <div class="masonry">
        <?php foreach ($works as $w): ?>
          <a href="<?= e(img($w['imagem'])) ?>" class="masonry-item" data-cat="<?= e($w['categoria_slug'] ?? '') ?>" data-lightbox data-caption="<?= e($w['titulo'] . ($w['descricao'] ? ' — ' . $w['descricao'] : '')) ?>">
            <img src="<?= e(img($w['imagem'])) ?>" alt="<?= e($w['titulo']) ?>" loading="lazy">
            <span class="gallery-cap"><strong><?= e($w['titulo']) ?></strong><?php if ($w['categoria_nome']): ?><small><?= e($w['categoria_nome']) ?></small><?php endif; ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty">
        <?= icon('image') ?>
        <p>Em breve, novos trabalhos por aqui. Acompanhe as peças mais recentes no nosso Instagram.</p>
        <a href="<?= e(instagram_url()) ?>" class="btn btn-dark" target="_blank" rel="noopener"><?= icon('instagram') ?>@<?= e(ltrim(setting('instagram', 'pmlaserstudio'), '@')) ?></a>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
