<?php
require __DIR__ . '/includes/bootstrap.php';

$active = 'inicio';
$bodyClass = 'home';

$featured = q("SELECT p.*, c.nome AS categoria_nome, c.slug AS categoria_slug FROM produtos p LEFT JOIN categorias c ON c.id = p.categoria_id WHERE p.ativo = 1 AND p.destaque = 1 ORDER BY c.ordem, p.ordem, p.nome LIMIT 8")->fetchAll();
$works = q("SELECT g.*, c.nome AS categoria_nome FROM galeria g LEFT JOIN categorias c ON c.id = g.categoria_id ORDER BY g.ordem, g.criado_em DESC LIMIT 6")->fetchAll();

$title = setting('hero_titulo', 'Transformamos suas ideias em peças únicas.');
$highlight = setting('hero_destaque');
$titleHtml = e($title);
if ($highlight !== '' && str_contains($title, $highlight)) {
    $titleHtml = str_replace(e($highlight), '<em>' . e($highlight) . '</em>', $titleHtml);
}
$heroImage = setting('hero_imagem');

$steps = [
    ['bag', 'Escolha o produto', 'Navegue pelo catálogo ou conte o que você procura.'],
    ['image', 'Envie sua ideia ou arte', 'Nome, frase, logo, foto de referência ou um rascunho.'],
    ['receipt', 'Receba seu orçamento', 'Respondemos pelo WhatsApp com valores e prazo.'],
    ['check', 'Aprove a personalização', 'Você vê a prévia da arte antes de qualquer gravação.'],
    ['box', 'Receba seu produto', 'Peça gravada, conferida e pronta para entregar.'],
];
$difIcons = ['target', 'diamond', 'layers', 'chat'];

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-glow" aria-hidden="true"></div>
  <div class="wrap hero-grid">
    <div class="hero-copy">
      <p class="eyebrow reveal">Gravação e personalização a laser</p>
      <h1 class="reveal"><?= $titleHtml ?></h1>
      <p class="hero-sub reveal"><?= e(setting('hero_subtitulo')) ?></p>
      <div class="hero-actions reveal">
        <a href="<?= e(wa('orcamento')) ?>" class="btn btn-gold" target="_blank" rel="noopener"><?= icon('whatsapp') ?>Solicitar orçamento</a>
        <a href="#produtos" class="btn btn-outline">Conheça nossos produtos<?= icon('arrow-down') ?></a>
      </div>
    </div>
    <div class="hero-visual reveal" aria-hidden="true">
      <div class="laser-stage">
        <div class="bed"></div>
        <div class="plate<?= $heroImage ? ' plate-photo' : '' ?>">
          <?php if ($heroImage): ?>
            <img src="<?= e(img($heroImage)) ?>" alt="" class="plate-img">
            <div class="gantry"><span class="carriage"><i></i></span></div>
          <?php else: ?>
            <div class="engrave-box">
              <img src="<?= url('assets/img/logo-dark-mark.png') ?>" alt="" class="engrave-ghost" width="363" height="230">
              <div class="engrave-mask"><img src="<?= url('assets/img/logo-dark-mark.png') ?>" alt="" class="engrave" width="363" height="230"></div>
              <div class="gantry"><span class="carriage"><i></i></span></div>
            </div>
          <?php endif; ?>
        </div>
        <span class="stage-label">PM Laser Studio · <b>gravando</b></span>
      </div>
    </div>
  </div>
</section>

<section class="features" aria-label="Diferenciais">
  <div class="wrap features-grid">
    <?php for ($i = 1; $i <= 4; $i++): ?>
      <div class="feature reveal">
        <?= icon($difIcons[$i - 1]) ?>
        <div>
          <h3><?= e(setting("dif{$i}_titulo")) ?></h3>
          <p><?= e(setting("dif{$i}_texto")) ?></p>
        </div>
      </div>
    <?php endfor; ?>
  </div>
</section>

<section class="section section-light" id="produtos">
  <div class="wrap">
    <header class="section-head reveal">
      <p class="eyebrow">Catálogo</p>
      <h2>Nossos <em>produtos</em></h2>
      <p>Escolha uma categoria e personalize do seu jeito. Os valores variam conforme o modelo, a quantidade e a arte — consulte pelo WhatsApp.</p>
    </header>
    <div class="cat-grid">
      <?php foreach (categories() as $c): ?>
        <a href="<?= url('produtos.php?categoria=' . urlencode($c['slug'])) ?>" class="cat-card reveal">
          <img src="<?= e(img($c['imagem'], $c['slug'])) ?>" alt="" loading="lazy" width="600" height="450">
          <span class="cat-info">
            <strong><?= e($c['nome']) ?></strong>
            <small><?= (int)$c['total'] ?> <?= (int)$c['total'] === 1 ? 'modelo' : 'modelos' ?></small>
          </span>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if ($featured): ?>
      <div class="sub-head reveal">
        <h3>Em destaque</h3>
        <a href="<?= url('produtos.php') ?>" class="btn-link">Ver todos os produtos<?= icon('arrow-right') ?></a>
      </div>
      <div class="product-grid">
        <?php foreach ($featured as $p) include __DIR__ . '/includes/product-card.php'; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section section-dark how" id="como-funciona">
  <div class="wrap">
    <header class="section-head reveal">
      <p class="eyebrow">Processo</p>
      <h2>Como <em>funciona</em></h2>
      <p>Do primeiro contato à peça pronta, você acompanha cada etapa.</p>
    </header>
    <ol class="steps">
      <?php foreach ($steps as $i => [$ic, $t, $d]): ?>
        <li class="step reveal" style="--d:<?= $i * 90 ?>ms">
          <span class="step-num"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <span class="step-icon"><?= icon($ic) ?></span>
          <h3><?= e($t) ?></h3>
          <p><?= e($d) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="section section-light">
  <div class="wrap">
    <header class="section-head reveal">
      <p class="eyebrow">Portfólio</p>
      <h2>Trabalhos <em>realizados</em></h2>
      <p>Detalhes, acabamentos e peças que já saíram do nosso laser.</p>
    </header>
    <?php if ($works): ?>
      <div class="gallery-grid">
        <?php foreach ($works as $w): ?>
          <a href="<?= e(img($w['imagem'])) ?>" class="gallery-item reveal" data-lightbox data-caption="<?= e($w['titulo']) ?>">
            <img src="<?= e(img($w['imagem'])) ?>" alt="<?= e($w['titulo']) ?>" loading="lazy">
            <span class="gallery-cap"><strong><?= e($w['titulo']) ?></strong><?php if ($w['categoria_nome']): ?><small><?= e($w['categoria_nome']) ?></small><?php endif; ?></span>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="center reveal"><a href="<?= url('galeria.php') ?>" class="btn btn-dark">Ver galeria completa<?= icon('arrow-right') ?></a></div>
    <?php else: ?>
      <div class="empty reveal">
        <?= icon('image') ?>
        <p>Nossa galeria está sendo preparada. Enquanto isso, acompanhe os trabalhos mais recentes no Instagram.</p>
        <a href="<?= e(instagram_url()) ?>" class="btn btn-dark" target="_blank" rel="noopener"><?= icon('instagram') ?>@<?= e(ltrim(setting('instagram', 'pmlaserstudio'), '@')) ?></a>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section section-dark cta">
  <div class="wrap cta-grid">
    <div class="reveal">
      <p class="eyebrow">Atendimento</p>
      <h2><?= e(setting('cta_titulo')) ?></h2>
      <p><?= e(setting('cta_texto')) ?></p>
    </div>
    <div class="cta-buttons reveal">
      <a href="<?= e(wa('orcamento')) ?>" target="_blank" rel="noopener" class="cta-btn"><?= icon('receipt') ?><span><strong>Solicitar orçamento</strong><small>Valores e prazos sem compromisso</small></span><?= icon('arrow-right') ?></a>
      <a href="<?= url('produtos.php') ?>" class="cta-btn"><?= icon('pen') ?><span><strong>Personalizar meu produto</strong><small>Escolha a peça no catálogo</small></span><?= icon('arrow-right') ?></a>
      <a href="<?= e(wa('ideia')) ?>" target="_blank" rel="noopener" class="cta-btn"><?= icon('idea') ?><span><strong>Tenho uma ideia para realizar</strong><small>Conte o que você imaginou</small></span><?= icon('arrow-right') ?></a>
      <a href="<?= e(wa('atendente')) ?>" target="_blank" rel="noopener" class="cta-btn"><?= icon('chat') ?><span><strong>Falar com um atendente</strong><small><?= e(setting('horario')) ?></small></span><?= icon('arrow-right') ?></a>
    </div>
  </div>
</section>

<section class="section section-light about" id="sobre">
  <div class="wrap about-grid">
    <div class="about-mark reveal"><img src="<?= url('assets/img/logo.png') ?>" alt="Logo PM Laser Studio" loading="lazy" width="474" height="329"></div>
    <div class="reveal">
      <p class="eyebrow">Sobre</p>
      <h2><?= e(setting('sobre_titulo')) ?></h2>
      <div class="prose"><?= nl2p(setting('sobre_texto')) ?></div>
      <a href="<?= url('orcamento.php') ?>" class="btn btn-dark">Fazer uma solicitação<?= icon('arrow-right') ?></a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
