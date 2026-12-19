<?php
require __DIR__ . '/includes/bootstrap.php';

$bodyClass = 'home';
$works = q('SELECT g.*, c.nome AS categoria_nome FROM galeria g LEFT JOIN categorias c ON c.id = g.categoria_id ORDER BY g.ordem, g.criado_em DESC LIMIT 6')->fetchAll();
$heroImage = setting('hero_imagem');
$title = setting('hero_titulo', 'Transformamos suas ideias em peças únicas.');
$muted = setting('hero_destaque');
$titleHtml = e($title);
if ($muted !== '' && str_contains($title, $muted)) $titleHtml = str_replace(e($muted), '<span class="dim">' . e($muted) . '</span>', $titleHtml);

$steps = [
    ['Escolha a peça', 'Copo, garrafa, placa, chaveiro ou uma peça sua.'],
    ['Envie sua ideia ou arte', 'Um nome, uma frase, um logotipo, uma foto de referência ou um rascunho.'],
    ['Receba o orçamento', 'Respondemos pelo WhatsApp com valor e prazo.'],
    ['Aprove a arte', 'Você vê como vai ficar antes de qualquer gravação.'],
    ['Receba a peça pronta', 'Gravada, conferida e pronta para entregar.'],
];

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-bg" aria-hidden="true">
    <div class="plate<?= $heroImage ? ' plate-photo' : '' ?>">
      <?php if ($heroImage): ?>
        <img src="<?= e(img($heroImage)) ?>" alt="" class="plate-img">
      <?php else: ?>
        <div class="engrave-box">
          <img src="<?= url('assets/img/logo-dark-mark.png') ?>" alt="" class="engrave-ghost" width="363" height="230">
          <div class="engrave-mask"><img src="<?= url('assets/img/logo-dark-mark.png') ?>" alt="" class="engrave" width="363" height="230"></div>
          <div class="gantry"><span class="carriage"></span></div>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <div class="wrap hero-inner">
    <p class="hero-tag">Gravação e personalização a laser</p>
    <h1><?= $titleHtml ?></h1>
    <p class="hero-sub"><?= e(setting('hero_subtitulo')) ?></p>
    <div class="hero-actions">
      <a href="<?= e(wa('orcamento')) ?>" class="btn btn-gold" target="_blank" rel="noopener"><?= icon('whatsapp') ?>Solicitar orçamento</a>
      <a href="#gravamos" class="btn btn-glass">Conheça nossos produtos</a>
    </div>
    <p class="hero-loc"><span>Onde estamos</span><?= e(setting('cidade', 'Codó – MA')) ?>. Enviamos para outras cidades, consulte.</p>
  </div>
</section>

<div class="ticker" aria-label="Materiais que gravamos">
  <div class="ticker-track">
    <?php for ($r = 0; $r < 2; $r++): foreach (['Aço inox', 'Alumínio', 'Madeira', 'MDF', 'Couro sintético', 'Acrílico', 'Bambu', 'Metal anodizado'] as $m): ?><span<?= $r ? ' aria-hidden="true"' : '' ?>><?= $m ?></span><?php endforeach; endfor; ?>
  </div>
</div>

<section class="block" id="gravamos">
  <div class="wrap">
    <div class="block-head">
      <h2><span>Peças personalizadas.</span>O que gravamos</h2>
      <p>Toque em um item para pedir o orçamento direto no WhatsApp. Os valores dependem da peça, da quantidade e da arte.</p>
    </div>
    <ul class="engrave-list">
      <?php foreach (categories() as $c): ?>
        <li>
          <a href="<?= e(wa('produto', ['produto' => $c['nome']])) ?>" target="_blank" rel="noopener">
            <span class="item-name"><?= e($c['nome']) ?></span>
            <span class="item-desc"><?= e($c['descricao']) ?></span>
            <span class="item-cta">Pedir orçamento</span>
          </a>
        </li>
      <?php endforeach; ?>
      <li class="item-other">
        <a href="<?= e(wa('ideia')) ?>" target="_blank" rel="noopener">
          <span class="item-name">Outra peça</span>
          <span class="item-desc">Tem um objeto e quer gravar nele? Mande uma foto e avaliamos se o material é compatível.</span>
          <span class="item-cta">Enviar foto</span>
        </a>
      </li>
    </ul>
    <p class="materials">Trabalhamos com inox, alumínio, madeira, MDF, couro sintético, acrílico e outros materiais compatíveis.</p>
  </div>
</section>

<section class="block block-dark" id="como-funciona">
  <div class="wrap">
    <div class="block-head">
      <h2><span>Simples e acompanhado.</span>Como funciona</h2>
      <p>Do primeiro contato à peça pronta, tudo pelo WhatsApp.</p>
    </div>
    <ol class="steps">
      <?php foreach ($steps as [$t, $d]): ?>
        <li><span class="step-n"><?= str_pad((string)(array_search($t, array_column($steps, 0)) + 1), 2, '0', STR_PAD_LEFT) ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="block" id="trabalhos">
  <div class="wrap">
    <div class="block-head block-head-row">
      <h2><span>Feito no nosso laser.</span>Trabalhos realizados</h2>
      <?php if ($works): ?><a href="<?= url('galeria.php') ?>" class="text-link">Ver a galeria completa</a><?php endif; ?>
    </div>
    <?php if ($works): ?>
      <div class="work-grid">
        <?php foreach ($works as $w): ?>
          <figure class="work">
            <a href="<?= e(img($w['imagem'])) ?>" data-lightbox data-caption="<?= e($w['titulo']) ?>"><img src="<?= e(img($w['imagem'])) ?>" alt="<?= e($w['titulo']) ?>" loading="lazy"></a>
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

<section class="block block-rule" id="sobre">
  <div class="wrap about-grid">
    <div>
      <h2><?= e(setting('sobre_titulo')) ?></h2>
      <div class="prose"><?= nl2p(setting('sobre_texto')) ?></div>
    </div>
    <dl class="facts">
      <?php for ($i = 1; $i <= 4; $i++): if (!setting("dif{$i}_titulo")) continue; ?>
        <div><dt><?= e(setting("dif{$i}_titulo")) ?></dt><dd><?= e(setting("dif{$i}_texto")) ?></dd></div>
      <?php endfor; ?>
    </dl>
  </div>
</section>

<section class="block block-dark contact" id="contato">
  <div class="wrap contact-grid">
    <div>
      <h2><?= e(setting('cta_titulo')) ?></h2>
      <p><?= e(setting('cta_texto')) ?></p>
      <?php if (wa_number()): ?><a href="<?= e(wa('atendente')) ?>" class="big-number" target="_blank" rel="noopener"><?= e(setting('whatsapp')) ?></a><?php endif; ?>
    </div>
    <ul class="action-list">
      <li><a href="<?= e(wa('orcamento')) ?>" target="_blank" rel="noopener">Solicitar orçamento</a></li>
      <li><a href="#gravamos">Personalizar meu produto</a></li>
      <li><a href="<?= e(wa('ideia')) ?>" target="_blank" rel="noopener">Tenho uma ideia para realizar</a></li>
      <li><a href="<?= e(wa('atendente')) ?>" target="_blank" rel="noopener">Falar com um atendente</a></li>
      <li><a href="<?= url('orcamento.php') ?>">Enviar a arte por formulário</a></li>
    </ul>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
