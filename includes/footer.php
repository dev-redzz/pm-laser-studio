</main>
<footer class="site-footer">
  <div class="wrap footer-grid">
    <div class="footer-brand">
      <img src="<?= url('assets/img/logo-dark.png') ?>" alt="PM Laser Studio — Personalizados a Laser" width="190" height="132" loading="lazy">
      <p><?= e(setting('footer_texto')) ?></p>
    </div>
    <div>
      <h3>Navegue</h3>
      <ul>
        <li><a href="<?= url('#produtos') ?>">O que gravamos</a></li>
        <li><a href="<?= url('galeria.php') ?>">Galeria de trabalhos</a></li>
        <li><a href="<?= url('#como-funciona') ?>">Como funciona</a></li>
        <li><a href="<?= url('orcamento.php') ?>">Solicitar orçamento</a></li>
      </ul>
    </div>
    <div>
      <h3>Categorias</h3>
      <ul>
        <?php foreach (array_slice(categories(), 0, 7) as $c): ?>
          <li><a href="<?= e(wa('produto', ['produto' => $c['nome']])) ?>" target="_blank" rel="noopener"><?= e($c['nome']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h3>Contato</h3>
      <ul class="contact-list">
        <?php if (wa_number()): ?><li><?= icon('whatsapp') ?><a href="<?= e(wa('atendente')) ?>" target="_blank" rel="noopener"><?= e(setting('whatsapp')) ?></a></li><?php endif; ?>
        <?php if (setting('telefone')): ?><li><?= icon('phone') ?><a href="tel:+55<?= digits(setting('telefone')) ?>"><?= e(setting('telefone')) ?></a></li><?php endif; ?>
        <li><?= icon('instagram') ?><a href="<?= e(instagram_url()) ?>" target="_blank" rel="noopener">@<?= e(ltrim(setting('instagram', 'pmlaserstudio'), '@')) ?></a></li>
        <?php if (setting('email')): ?><li><?= icon('mail') ?><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></li><?php endif; ?>
        <?php if (setting('endereco') || setting('cidade')): ?><li><?= icon('pin') ?><span><?= e(trim(setting('endereco') . (setting('endereco') && setting('cidade') ? ' — ' : '') . setting('cidade'))) ?></span></li><?php endif; ?>
        <?php if (setting('horario')): ?><li><?= icon('clock') ?><span><?= e(setting('horario')) ?></span></li><?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="wrap footer-bottom">
    <span>© <?= date('Y') ?> <?= e(setting('empresa', 'PM Laser Studio')) ?>. Todos os direitos reservados.</span>
    <span>Valores sob consulta. Imagens ilustrativas.</span>
  </div>
</footer>
<a href="<?= e(wa('atendente')) ?>" class="wa-float" target="_blank" rel="noopener" aria-label="Falar com um atendente no WhatsApp"><?= icon('whatsapp') ?><span>Fale conosco</span></a>
<script src="<?= url('assets/js/main.js') ?>?v=7" defer></script>
</body>
</html>
