<?php
require __DIR__ . '/includes/bootstrap.php';

$tipos = [
    'orcamento' => 'Orçamento de uma peça',
    'ideia' => 'Tenho uma ideia para realizar',
    'corporativo' => 'Pedido para empresa ou brindes',
];
$cats = categories();

$data = [
    'nome' => '', 'whatsapp' => '', 'email' => '', 'item' => (string)($_GET['item'] ?? ''),
    'tipo' => array_key_exists($_GET['tipo'] ?? '', $tipos) ? $_GET['tipo'] : 'orcamento',
    'quantidade' => '', 'prazo' => '', 'mensagem' => '',
];
$errors = [];
$done = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($data as $k => $v) $data[$k] = trim((string)($_POST[$k] ?? ''));
    if (!array_key_exists($data['tipo'], $tipos)) $data['tipo'] = 'orcamento';

    if (($_POST['site'] ?? '') !== '') exit;
    if (time() - ($_SESSION['last_request'] ?? 0) < 30) $errors[] = 'Você acabou de enviar uma solicitação. Aguarde 30 segundos para enviar outra.';
    if (mb_strlen($data['nome']) < 2) $errors[] = 'Informe seu nome.';
    if (strlen(digits($data['whatsapp'])) < 10) $errors[] = 'Informe o WhatsApp com DDD.';
    if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Confira o e-mail: ele parece incompleto.';
    if (mb_strlen($data['mensagem']) < 5 && $data['item'] === '') $errors[] = 'Escolha o que você quer gravar ou descreva a sua ideia.';
    foreach (['nome' => 120, 'whatsapp' => 30, 'email' => 150, 'quantidade' => 30, 'prazo' => 60, 'mensagem' => 3000] as $k => $max) {
        $data[$k] = mb_substr($data[$k], 0, $max);
    }

    $item = null;
    foreach ($cats as $c) if ($c['slug'] === $data['item']) $item = $c;

    $file = null;
    if (!$errors) {
        try {
            $file = upload_file($_FILES['arquivo'] ?? [], 'solicitacoes', ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf']);
        } catch (RuntimeException $ex) {
            $errors[] = 'Arte ou referência: ' . $ex->getMessage();
        }
    }

    if (!$errors) {
        q('INSERT INTO solicitacoes (nome, whatsapp, email, produto_nome, tipo, quantidade, prazo, mensagem, arquivo, ip) VALUES (?,?,?,?,?,?,?,?,?,?)', [
            $data['nome'], $data['whatsapp'], $data['email'] ?: null, $item['nome'] ?? null,
            $data['tipo'], $data['quantidade'] ?: null, $data['prazo'] ?: null, $data['mensagem'] ?: null, $file, $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
        $id = (int)db()->lastInsertId();
        $_SESSION['last_request'] = time();

        $lines = ["Olá, PM Laser Studio! Enviei a solicitação nº {$id} pelo site.", '', $tipos[$data['tipo']], 'Nome: ' . $data['nome']];
        if ($item) $lines[] = 'Peça: ' . $item['nome'];
        if ($data['quantidade']) $lines[] = 'Quantidade: ' . $data['quantidade'];
        if ($data['prazo']) $lines[] = 'Para quando: ' . $data['prazo'];
        if ($data['mensagem']) $lines[] = 'Detalhes: ' . $data['mensagem'];
        if ($file) $lines[] = 'Anexei uma arte no formulário.';
        $done = ['id' => $id, 'link' => wa_link(implode("\n", $lines))];
    }
}

$active = 'contato';
$pageTitle = 'Solicitar orçamento';
$pageDesc = 'Peça um orçamento de gravação e personalização a laser. Envie sua ideia ou arte e receba a resposta pelo WhatsApp.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div class="wrap">
    <h1>Solicitar orçamento</h1>
    <p>Conte o que você quer gravar e, se tiver, envie a arte. A resposta chega pelo WhatsApp, com valor e prazo.</p>
  </div>
</section>

<section class="block block-tight">
  <div class="wrap form-layout">
    <?php if ($done): ?>
      <div class="done">
        <h2>Solicitação nº <?= $done['id'] ?> recebida</h2>
        <p>Agora envie a mensagem pronta no WhatsApp para a gente começar. A conversa abre sozinha em instantes.</p>
        <a href="<?= e($done['link']) ?>" class="btn btn-gold" id="wa-continue"><?= icon('whatsapp') ?>Continuar no WhatsApp</a>
      </div>
      <script>setTimeout(function(){location.href=document.getElementById('wa-continue').href},2500)</script>
    <?php else: ?>
      <form method="post" enctype="multipart/form-data" class="quote-form" novalidate>
        <?= csrf_field() ?>
        <input type="text" name="site" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <?php if ($errors): ?>
          <div class="alert" role="alert"><?php foreach ($errors as $er): ?><p><?= e($er) ?></p><?php endforeach; ?></div>
        <?php endif; ?>

        <fieldset class="choice">
          <legend>O que você precisa?</legend>
          <?php foreach ($tipos as $k => $label): ?>
            <label><input type="radio" name="tipo" value="<?= $k ?>" <?= $data['tipo'] === $k ? 'checked' : '' ?>><span><?= e($label) ?></span></label>
          <?php endforeach; ?>
        </fieldset>

        <div class="row">
          <label class="field"><span>Nome</span><input type="text" name="nome" value="<?= e($data['nome']) ?>" required autocomplete="name"></label>
          <label class="field"><span>WhatsApp com DDD</span><input type="tel" name="whatsapp" value="<?= e($data['whatsapp']) ?>" required autocomplete="tel" placeholder="(99) 9 9999-9999" data-mask="phone"></label>
        </div>
        <label class="field"><span>E-mail, se preferir</span><input type="email" name="email" value="<?= e($data['email']) ?>" autocomplete="email"></label>
        <label class="field"><span>O que você quer gravar</span>
          <select name="item">
            <option value="">Ainda não sei ou é outra peça</option>
            <?php foreach ($cats as $c): ?><option value="<?= e($c['slug']) ?>" <?= $data['item'] === $c['slug'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option><?php endforeach; ?>
          </select>
        </label>
        <div class="row">
          <label class="field"><span>Quantidade</span><input type="text" name="quantidade" value="<?= e($data['quantidade']) ?>" placeholder="1, 20, 100 unidades"></label>
          <label class="field"><span>Para quando</span><input type="text" name="prazo" value="<?= e($data['prazo']) ?>" placeholder="Até 15/03, sem pressa"></label>
        </div>
        <label class="field"><span>Conte a sua ideia</span><textarea name="mensagem" rows="5" placeholder="Nome, frase, data, onde vai a gravação, para qual ocasião"><?= e($data['mensagem']) ?></textarea></label>
        <label class="file">
          <input type="file" name="arquivo" accept=".jpg,.jpeg,.png,.webp,.pdf">
          <span class="file-title">Anexar arte ou referência</span>
          <span class="file-hint" data-file-label>JPG, PNG, WEBP ou PDF, até <?= (int)$CONFIG['upload_max_mb'] ?> MB. Opcional.</span>
        </label>
        <button type="submit" class="btn btn-gold btn-block"><?= icon('whatsapp') ?>Enviar e abrir o WhatsApp</button>
      </form>
    <?php endif; ?>

    <aside class="side">
      <h2>Prefere falar direto?</h2>
      <ul class="action-list action-list-light">
        <li><a href="<?= e(wa('atendente')) ?>" target="_blank" rel="noopener">Falar com um atendente</a></li>
        <li><a href="<?= e(wa('ideia')) ?>" target="_blank" rel="noopener">Tenho uma ideia para realizar</a></li>
        <li><a href="<?= e(instagram_url()) ?>" target="_blank" rel="noopener">Instagram @<?= e(ltrim(setting('instagram', 'pmlaserstudio'), '@')) ?></a></li>
      </ul>
      <?php if (setting('horario')): ?><p class="muted">Atendimento: <?= e(setting('horario')) ?>.</p><?php endif; ?>
      <?php if (setting('atendimento_info')): ?><p class="muted"><?= e(setting('atendimento_info')) ?></p><?php endif; ?>
    </aside>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
