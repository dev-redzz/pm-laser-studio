<?php
$cardLink = url('produto.php?p=' . urlencode($p['slug']));
$vars = ['produto' => $p['nome'], 'categoria' => $p['categoria_nome'] ?? ''];
?>
<article class="product-card reveal" data-cat="<?= e($p['categoria_slug'] ?? '') ?>">
  <a href="<?= $cardLink ?>" class="product-media">
    <img src="<?= e(img($p['imagem'], $p['categoria_slug'] ?? null)) ?>" alt="<?= e($p['nome']) ?>" loading="lazy" width="600" height="450">
    <span class="product-tag"><?= e($p['categoria_nome'] ?? 'Personalizado') ?></span>
  </a>
  <div class="product-body">
    <h3><a href="<?= $cardLink ?>"><?= e($p['nome']) ?></a></h3>
    <p><?= e(mb_strimwidth((string)$p['descricao'], 0, 130, '…', 'UTF-8')) ?></p>
    <?php if ($p['personalizacao']): ?>
      <p class="product-custom"><?= icon('pen') ?><span><?= e(mb_strimwidth($p['personalizacao'], 0, 90, '…', 'UTF-8')) ?></span></p>
    <?php endif; ?>
    <div class="product-actions">
      <a href="<?= e(wa('produto', $vars)) ?>" class="btn btn-gold btn-sm" target="_blank" rel="noopener"><?= icon('whatsapp') ?>Solicitar orçamento</a>
      <a href="<?= $cardLink ?>" class="btn-link">Detalhes<?= icon('arrow-right') ?></a>
    </div>
  </div>
</article>
