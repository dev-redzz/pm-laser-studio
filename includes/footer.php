</main>
<footer class="site-footer">
  <div class="wrap footer-grid">
    <div class="footer-brand">
      <img src="<?= url('assets/img/logo-dark.png') ?>" alt="PM Laser Studio, personalizados a laser" width="170" height="118" loading="lazy">
      <p><?= e(setting('footer_texto')) ?></p>
    </div>
    <dl class="footer-contact">
      <?php if (wa_number()): ?><div><dt>WhatsApp</dt><dd><a href="<?= e(wa('atendente')) ?>" target="_blank" rel="noopener"><?= e(setting('whatsapp')) ?></a></dd></div><?php endif; ?>
      <?php if (setting('telefone')): ?><div><dt>Telefone</dt><dd><a href="tel:+55<?= digits(setting('telefone')) ?>"><?= e(setting('telefone')) ?></a></dd></div><?php endif; ?>
      <div><dt>Instagram</dt><dd><a href="<?= e(instagram_url()) ?>" target="_blank" rel="noopener">@<?= e(ltrim(setting('instagram', 'pmlaserstudio'), '@')) ?></a></dd></div>
      <?php if (setting('email')): ?><div><dt>E-mail</dt><dd><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></dd></div><?php endif; ?>
      <?php if (setting('endereco') || setting('cidade')): ?><div><dt>Onde estamos</dt><dd><?= e(trim(setting('endereco') . (setting('endereco') && setting('cidade') ? ', ' : '') . setting('cidade'))) ?></dd></div><?php endif; ?>
      <?php if (setting('horario')): ?><div><dt>Atendimento</dt><dd><?= e(setting('horario')) ?></dd></div><?php endif; ?>
    </dl>
  </div>
  <div class="wrap footer-bottom">
    <p>© <?= date('Y') ?> <?= e(setting('empresa', 'PM Laser Studio')) ?>. Todos os direitos reservados.</p>
    <p>Valores sob consulta.</p>
  </div>
</footer>
<a href="<?= e(wa('atendente')) ?>" class="wa-float" target="_blank" rel="noopener" aria-label="Falar com um atendente no WhatsApp"><?= icon('whatsapp') ?></a>
<script src="<?= url('assets/js/main.js') ?>?v=3" defer></script>
</body>
</html>
