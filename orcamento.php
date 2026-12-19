<?php
require __DIR__ . '/includes/bootstrap.php';

$tipos = [
    'orcamento' => 'Solicitar orçamento',
    'personalizar' => 'Personalizar um produto',
    'ideia' => 'Tenho uma ideia para realizar',
    'corporativo' => 'Pedido para empresa / brindes',
];
$products = q('SELECT p.id, p.nome, p.slug, c.nome AS categoria_nome FROM produtos p LEFT JOIN categorias c ON c.id = p.categoria_id WHERE p.ativo = 1 ORDER BY c.ordem, p.ordem, p.nome')->fetchAll();

$data = [
    'nome' => '', 'whatsapp' => '', 'email' => '', 'produto' => (string)($_GET['produto'] ?? ''),
    'tipo' => array_key_exists($_GET['tipo'] ?? '', $tipos) ? $_GET['tipo'] : 'orcamento',
    'quantidade' => '', 'prazo' => '', 'mensagem' => '',
];
if ($data['produto'] !== '' && $data['tipo'] === 'orcamento') $data['tipo'] = 'personalizar';
$errors = [];
$done = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($data as $k => $v) $data[$k] = trim((string)($_POST[$k] ?? ''));
    if (!array_key_exists($data['tipo'], $tipos)) $data['tipo'] = 'orcamento';

    if (($_POST['site'] ?? '') !== '') exit;
    if (time() - ($_SESSION['last_request'] ?? 0) < 30) $errors[] = 'Você acabou de enviar uma solicitação. Aguarde alguns segundos para enviar outra.';
    if (mb_strlen($data['nome']) < 2) $errors[] = 'Informe seu nome.';
    if (strlen(digits($data['whatsapp'])) < 10) $errors[] = 'Informe um WhatsApp válido com DDD.';
    if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail inválido.';
    if (mb_strlen($data['mensagem']) < 5 && $data['produto'] === '') $errors[] = 'Escolha um produto ou descreva o que você precisa.';
    foreach (['nome' => 120, 'whatsapp' => 30, 'email' => 150, 'quantidade' => 30, 'prazo' => 60, 'mensagem' => 3000] as $k => $max) {
        $data[$k] = mb_substr($data[$k], 0, $max);
    }

    $product = null;
    foreach ($products as $p) if ($p['slug'] === $data['produto']) $product = $p;

    $file = null;
    if (!$errors) {
        try {
            $file = upload_file($_FILES['arquivo'] ?? [], 'solicitacoes', ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf']);
        } catch (RuntimeException $ex) {
            $errors[] = 'Arte/referência: ' . $ex->getMessage();
        }
    }

    if (!$errors) {
        q('INSERT INTO solicitacoes (nome, whatsapp, email, produto_id, produto_nome, tipo, quantidade, prazo, mensagem, arquivo, ip) VALUES (?,?,?,?,?,?,?,?,?,?,?)', [
            $data['nome'], $data['whatsapp'], $data['email'] ?: null, $product['id'] ?? null, $product['nome'] ?? null,
            $data['tipo'], $data['quantidade'] ?: null, $data['prazo'] ?: null, $data['mensagem'] ?: null, $file, $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
        $id = (int)db()->lastInsertId();
        $_SESSION['last_request'] = time();

        $lines = ["Olá, PM Laser Studio! Acabei de enviar a solicitação *nº {$id}* pelo site.", '', '*' . $tipos[$data['tipo']] . '*', 'Nome: ' . $data['nome']];
        if ($product) $lines[] = 'Produto: ' . $product['nome'];
        if ($data['quantidade']) $lines[] = 'Quantidade: ' . $data['quantidade'];
        if ($data['prazo']) $lines[] = 'Prazo desejado: ' . $data['prazo'];
        if ($data['mensagem']) $lines[] = 'Detalhes: ' . $data['mensagem'];
        if ($file) $lines[] = 'Anexei uma arte/referência no formulário.';
        $done = ['id' => $id, 'link' => wa_link(implode("\n", $lines))];
    }
}

$active = 'contato';
$pageTitle = 'Solicitar orçamento';
$pageDesc = 'Solicite um orçamento de gravação e personalização a laser. Envie sua ideia ou arte e receba o retorno pelo WhatsApp.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Você está em"><a href="<?= url('') ?>">Início</a><span>/</span><b>Orçamento</b></nav>
    <h1>Solicite seu <em>orçamento</em></h1>
    <p>Conte o que você precisa e, se quiser, envie a sua arte. Respondemos pelo WhatsApp com valores e prazos.</p>
  </div>
</section>

<section class="section section-light">
  <div class="wrap form-layout">
    <?php if ($done): ?>
      <div class="success-card">
        <span class="success-icon"><?= icon('check') ?></span>
        <h2>Solicitação nº <?= $done['id'] ?> recebida!</h2>
        <p>Para agilizar, envie a mensagem pronta no nosso WhatsApp. Vamos abrir a conversa para você.</p>
        <a href="<?= e($done['link']) ?>" class="btn btn-gold" id="wa-continue"><?= icon('whatsapp') ?>Continuar no WhatsApp</a>
        <a href="<?= url('produtos.php') ?>" class="btn-link">Voltar ao catálogo<?= icon('arrow-right') ?></a>
      </div>
      <script>setTimeout(function(){location.href=document.getElementById('wa-continue').href},2500)</script>
    <?php else: ?>
      <form method="post" enctype="multipart/form-data" class="quote-form" novalidate>
        <?= csrf_field() ?>
        <input type="text" name="site" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <?php if ($errors): ?>
          <div class="alert alert-error" role="alert"><?php foreach ($errors as $er): ?><p><?= e($er) ?></p><?php endforeach; ?></div>
        <?php endif; ?>

        <fieldset class="tipo-group">
          <legend>O que você deseja?</legend>
          <?php foreach ($tipos as $k => $label): ?>
            <label class="tipo"><input type="radio" name="tipo" value="<?= $k ?>" <?= $data['tipo'] === $k ? 'checked' : '' ?>><span><?= e($label) ?></span></label>
          <?php endforeach; ?>
        </fieldset>

        <div class="field-row">
          <label class="field"><span>Nome *</span><input type="text" name="nome" value="<?= e($data['nome']) ?>" required autocomplete="name"></label>
          <label class="field"><span>WhatsApp com DDD *</span><input type="tel" name="whatsapp" value="<?= e($data['whatsapp']) ?>" required autocomplete="tel" placeholder="(99) 9 9999-9999" data-mask="phone"></label>
        </div>
        <label class="field"><span>E-mail <small>(opcional)</small></span><input type="email" name="email" value="<?= e($data['email']) ?>" autocomplete="email"></label>
        <label class="field"><span>Produto</span>
          <select name="produto">
            <option value="">Ainda não sei / outro</option>
            <?php $grp = null; foreach ($products as $p): ?>
              <?php if ($grp !== $p['categoria_nome']): if ($grp !== null) echo '</optgroup>'; $grp = $p['categoria_nome']; ?><optgroup label="<?= e($grp ?? 'Outros') ?>"><?php endif; ?>
              <option value="<?= e($p['slug']) ?>" <?= $data['produto'] === $p['slug'] ? 'selected' : '' ?>><?= e($p['nome']) ?></option>
            <?php endforeach; if ($grp !== null) echo '</optgroup>'; ?>
          </select>
        </label>
        <div class="field-row">
          <label class="field"><span>Quantidade</span><input type="text" name="quantidade" value="<?= e($data['quantidade']) ?>" placeholder="Ex.: 1, 20, 100 unidades"></label>
          <label class="field"><span>Para quando?</span><input type="text" name="prazo" value="<?= e($data['prazo']) ?>" placeholder="Ex.: até 15/03, sem pressa"></label>
        </div>
        <label class="field"><span>Conte sua ideia</span><textarea name="mensagem" rows="5" placeholder="Nome, frase, data, cores, onde será a gravação, ocasião..."><?= e($data['mensagem']) ?></textarea></label>
        <label class="file-drop">
          <input type="file" name="arquivo" accept=".jpg,.jpeg,.png,.webp,.pdf">
          <?= icon('upload') ?>
          <span><strong>Enviar arte ou referência</strong><small data-file-label>JPG, PNG, WEBP ou PDF — até <?= (int)$CONFIG['upload_max_mb'] ?> MB (opcional)</small></span>
        </label>
        <button type="submit" class="btn btn-gold btn-block"><?= icon('whatsapp') ?>Enviar solicitação</button>
        <p class="form-note">Ao enviar, sua solicitação fica registrada e abrimos o WhatsApp com a mensagem pronta.</p>
      </form>
    <?php endif; ?>

    <aside class="contact-aside">
      <h2>Prefere falar direto?</h2>
      <div class="cta-buttons cta-buttons-light">
        <a href="<?= e(wa('atendente')) ?>" target="_blank" rel="noopener" class="cta-btn"><?= icon('whatsapp') ?><span><strong>Falar com um atendente</strong><small><?= e(setting('whatsapp', 'WhatsApp')) ?></small></span><?= icon('arrow-right') ?></a>
        <a href="<?= e(wa('ideia')) ?>" target="_blank" rel="noopener" class="cta-btn"><?= icon('idea') ?><span><strong>Tenho uma ideia para realizar</strong><small>Conte pelo WhatsApp</small></span><?= icon('arrow-right') ?></a>
        <a href="<?= e(instagram_url()) ?>" target="_blank" rel="noopener" class="cta-btn"><?= icon('instagram') ?><span><strong>Instagram</strong><small>@<?= e(ltrim(setting('instagram', 'pmlaserstudio'), '@')) ?></small></span><?= icon('arrow-right') ?></a>
      </div>
      <ul class="contact-list">
        <?php if (setting('horario')): ?><li><?= icon('clock') ?><span><?= e(setting('horario')) ?></span></li><?php endif; ?>
        <?php if (setting('cidade')): ?><li><?= icon('pin') ?><span><?= e(trim(setting('endereco') . (setting('endereco') ? ' — ' : '') . setting('cidade'))) ?></span></li><?php endif; ?>
        <?php if (setting('atendimento_info')): ?><li><?= icon('sparkle') ?><span><?= e(setting('atendimento_info')) ?></span></li><?php endif; ?>
      </ul>
    </aside>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
