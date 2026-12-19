<?php
require __DIR__ . '/includes/bootstrap.php';

$active = 'inicio';
$bodyClass = 'home';

$works = q("SELECT g.*, c.nome AS categoria_nome FROM galeria g LEFT JOIN categorias c ON c.id = g.categoria_id ORDER BY g.ordem, g.criado_em DESC LIMIT 6")->fetchAll();

$title = setting('hero_titulo', 'Transformamos suas ideias em peças únicas.');
$highlight = setting('hero_destaque');
$titleHtml = e($title);
if ($highlight !== '' && str_contains($title, $highlight)) {
    $titleHtml = str_replace(e($highlight), '<span class="hl">' . e($highlight) . '</span>', $titleHtml);
}
$heroImage = setting('hero_imagem');

$steps = [
    ['bag', 'Escolha o produto', 'Veja o que gravamos ou conte o que você procura.'],
    ['image', 'Envie sua ideia ou arte', 'Nome, frase, logo, foto de referência ou um rascunho.'],
    ['receipt', 'Receba seu orçamento', 'Respondemos pelo WhatsApp com valores e prazo.'],
    ['check', 'Aprove a personalização', 'Você vê a prévia da arte antes de qualquer gravação.'],
    ['box', 'Receba seu produto', 'Peça gravada, conferida e pronta para entregar.'],
];

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="wrap hero-grid">
    <div class="hero-copy">
      <h1 ><?= $titleHtml ?></h1>
      <p class="hero-sub"><?= e(setting('hero_subtitulo')) ?></p>
      <div class="hero-actions">
        <a href="<?= e(wa('orcamento')) ?>" class="btn btn-gold" target="_blank" rel="noopener"><?= icon('whatsapp') ?>Solicitar orçamento</a>
        <a href="#produtos" class="btn btn-outline">Conheça nossos produtos</a>
      </div>
    </div>
    <div class="hero-visual" aria-hidden="true">
      <div class="laser-stage">
        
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
      </div>
    </div>
  </div>
</section>

<section class="features" aria-label="Diferenciais">
  <div class="wrap features-grid">
    <?php for ($i = 1; $i <= 4; $i++): ?>
      <div class="feature">
        
        <div>
          <h3><?= e(setting("dif{$i}_titulo")) ?></h3>
          <p><?= e(setting("dif{$i}_texto")) ?></p>
        </div>
      </div>
    <?php endfor; ?>
  </div>
</section>

<div class="ticker" aria-label="Materiais que gravamos">
  <div class="ticker-track">
    <?php for ($r = 0; $r < 2; $r++): foreach (['Aço inox', 'Alumínio', 'Madeira', 'MDF', 'Couro sintético', 'Acrílico', 'Bambu', 'Metal anodizado'] as $m): ?><span<?= $r ? ' aria-hidden="true"' : '' ?>><?= $m ?></span><?php endforeach; endfor; ?>
  </div>
</div>

<section class="section section-light" id="produtos">
  <div class="wrap">
    <header class="section-head">
      <h2>Nossos produtos</h2>
      <p>Escolha uma opção para pedir o orçamento direto no WhatsApp. Os valores variam conforme o modelo, a quantidade e a arte.</p>
    </header>
    <div class="cat-grid">
      <?php foreach (categories() as $c): ?>
        <a href="<?= e(wa('produto', ['produto' => $c['nome']])) ?>" class="cat-card" target="_blank" rel="noopener">
          <img src="<?= e(img($c['imagem'], $c['slug'])) ?>" alt="" loading="lazy" width="600" height="450">
          <span class="cat-info">
            <strong><?= e($c['nome']) ?></strong>
            <small>Pedir orçamento</small>
          </span>
        </a>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<section class="section section-dark how" id="como-funciona">
  <div class="wrap">
    <header class="section-head">
      <h2>Como funciona</h2>
      <p>Do primeiro contato à peça pronta, você acompanha cada etapa.</p>
    </header>
    <ol class="steps">
      <?php foreach ($steps as $i => [$ic, $t, $d]): ?>
        <li class="step">
          <span class="step-num"><?= $i + 1 ?></span>
          
          <h3><?= e($t) ?></h3>
          <p><?= e($d) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="section section-light">
  <div class="wrap">
    <header class="section-head">
      <h2>Trabalhos realizados</h2>
      <p>Detalhes, acabamentos e peças que já saíram do nosso laser.</p>
    </header>
    <?php if ($works): ?>
      <div class="gallery-grid">
        <?php foreach ($works as $w): ?>
          <a href="<?= e(img($w['imagem'])) ?>" class="gallery-item" data-lightbox data-caption="<?= e($w['titulo']) ?>">
            <img src="<?= e(img($w['imagem'])) ?>" alt="<?= e($w['titulo']) ?>" loading="lazy">
            <span class="gallery-cap"><strong><?= e($w['titulo']) ?></strong><?php if ($w['categoria_nome']): ?><small><?= e($w['categoria_nome']) ?></small><?php endif; ?></span>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="center"><a href="<?= url('galeria.php') ?>" class="btn btn-dark">Ver galeria completa</a></div>
    <?php else: ?>
      <div class="empty">
        
        <p>Nossa galeria está sendo preparada. Enquanto isso, acompanhe os trabalhos mais recentes no Instagram.</p>
        <a href="<?= e(instagram_url()) ?>" class="btn btn-dark" target="_blank" rel="noopener"><?= icon('instagram') ?>@<?= e(ltrim(setting('instagram', 'pmlaserstudio'), '@')) ?></a>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section section-dark cta">
  <div class="wrap cta-grid">
    <div>
      <h2><?= e(setting('cta_titulo')) ?></h2>
      <p><?= e(setting('cta_texto')) ?></p>
    </div>
    <div class="cta-buttons">
      <a href="<?= e(wa('orcamento')) ?>" target="_blank" rel="noopener" class="cta-btn"><span><strong>Solicitar orçamento</strong><small>Valores e prazos sem compromisso</small></span></a>
      <a href="#produtos" class="cta-btn"><span><strong>Personalizar meu produto</strong><small>Escolha a peça e peça o orçamento</small></span></a>
      <a href="<?= e(wa('ideia')) ?>" target="_blank" rel="noopener" class="cta-btn"><span><strong>Tenho uma ideia para realizar</strong><small>Conte o que você imaginou</small></span></a>
      <a href="<?= e(wa('atendente')) ?>" target="_blank" rel="noopener" class="cta-btn"><span><strong>Falar com um atendente</strong><small><?= e(setting('horario')) ?></small></span></a>
    </div>
  </div>
</section>

<section class="section section-light about" id="sobre">
  <div class="wrap about-grid">
    <div class="about-mark"><img src="<?= url('assets/img/logo.png') ?>" alt="Logo PM Laser Studio" loading="lazy" width="474" height="329"></div>
    <div>
      <h2><?= e(setting('sobre_titulo')) ?></h2>
      <div class="prose"><?= nl2p(setting('sobre_texto')) ?></div>
      <a href="<?= url('orcamento.php') ?>" class="btn btn-dark">Fazer uma solicitação</a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
