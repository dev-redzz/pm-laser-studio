<?php
require __DIR__ . '/_layout.php';

$id = (int)($_GET['id'] ?? 0);
$p = $id ? q('SELECT * FROM produtos WHERE id = ?', [$id])->fetch() : null;
if ($id && !$p) redirect('produtos.php');
$p = $p ?: ['id' => 0, 'categoria_id' => null, 'nome' => '', 'descricao' => '', 'personalizacao' => '', 'materiais' => '', 'imagem' => null, 'destaque' => 0, 'ativo' => 1, 'ordem' => 0];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    if (isset($_POST['remove_foto'])) {
        $f = q('SELECT * FROM produto_fotos WHERE id = ? AND produto_id = ?', [(int)$_POST['remove_foto'], $id])->fetch();
        if ($f) {
            delete_upload($f['imagem']);
            q('DELETE FROM produto_fotos WHERE id = ?', [$f['id']]);
            flash('Foto removida.');
        }
        redirect('produto.php?id=' . $id);
    }

    $p['nome'] = trim((string)($_POST['nome'] ?? ''));
    $p['categoria_id'] = post_int('categoria_id') ?: null;
    $p['descricao'] = trim((string)($_POST['descricao'] ?? ''));
    $p['personalizacao'] = trim((string)($_POST['personalizacao'] ?? ''));
    $p['materiais'] = trim((string)($_POST['materiais'] ?? ''));
    $p['destaque'] = isset($_POST['destaque']) ? 1 : 0;
    $p['ativo'] = isset($_POST['ativo']) ? 1 : 0;
    $p['ordem'] = post_int('ordem');

    if (mb_strlen($p['nome']) < 2) $errors[] = 'Informe o nome do produto.';

    $newMain = null;
    $extras = [];
    if (!$errors) {
        try {
            $newMain = upload_file($_FILES['imagem'] ?? [], 'produtos');
            foreach (files_array($_FILES['fotos'] ?? []) as $f) {
                if ($path = upload_file($f, 'produtos')) $extras[] = $path;
            }
        } catch (RuntimeException $ex) {
            $errors[] = $ex->getMessage();
            delete_upload($newMain);
            foreach ($extras as $x) delete_upload($x);
        }
    }

    if (!$errors) {
        if ($newMain || isset($_POST['remove_imagem'])) {
            delete_upload($p['imagem']);
            $p['imagem'] = $newMain;
        }
        $slug = unique_slug('produtos', $p['nome'], $id);
        $vals = [$p['categoria_id'], $p['nome'], $slug, $p['descricao'], $p['personalizacao'], $p['materiais'] ?: null, $p['imagem'], $p['destaque'], $p['ativo'], $p['ordem']];
        if ($id) {
            q('UPDATE produtos SET categoria_id=?, nome=?, slug=?, descricao=?, personalizacao=?, materiais=?, imagem=?, destaque=?, ativo=?, ordem=? WHERE id=?', [...$vals, $id]);
        } else {
            q('INSERT INTO produtos (categoria_id, nome, slug, descricao, personalizacao, materiais, imagem, destaque, ativo, ordem) VALUES (?,?,?,?,?,?,?,?,?,?)', $vals);
            $id = (int)db()->lastInsertId();
        }
        foreach ($extras as $i => $x) q('INSERT INTO produto_fotos (produto_id, imagem, ordem) VALUES (?,?,?)', [$id, $x, $i]);
        flash('Produto salvo.');
        redirect('produto.php?id=' . $id);
    }
}

$fotos = $id ? q('SELECT * FROM produto_fotos WHERE produto_id = ? ORDER BY ordem, id', [$id])->fetchAll() : [];
$catSlug = null;
foreach (categories() as $c) if ($c['id'] === (int)$p['categoria_id']) $catSlug = $c['slug'];

admin_header($id ? 'Editar produto' : 'Novo produto', 'produtos');
?>
<a href="produtos.php" class="a-link back">← Voltar aos produtos</a>
<?php if ($errors): ?><div class="adm-alert adm-alert-error"><?= implode('<br>', array_map('e', $errors)) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form-grid">
  <?= csrf_field() ?>
  <section class="card">
    <label class="f"><span>Nome do produto *</span><input type="text" name="nome" value="<?= e($p['nome']) ?>" required maxlength="150"></label>
    <label class="f"><span>Categoria</span>
      <select name="categoria_id">
        <option value="">Sem categoria</option>
        <?php foreach (categories() as $c): ?><option value="<?= $c['id'] ?>" <?= (int)$p['categoria_id'] === $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option><?php endforeach; ?>
      </select>
    </label>
    <label class="f"><span>Descrição</span><textarea name="descricao" rows="5"><?= e($p['descricao']) ?></textarea></label>
    <label class="f"><span>Possibilidades de personalização</span><textarea name="personalizacao" rows="3" placeholder="Ex.: nome, frase, data, logotipo ou arte própria"><?= e($p['personalizacao']) ?></textarea></label>
    <label class="f"><span>Materiais</span><input type="text" name="materiais" value="<?= e($p['materiais']) ?>" placeholder="Ex.: aço inox, madeira, MDF"></label>
    <div class="f-row">
      <label class="check"><input type="checkbox" name="ativo" <?= $p['ativo'] ? 'checked' : '' ?>> Exibir no site</label>
      <label class="check"><input type="checkbox" name="destaque" <?= $p['destaque'] ? 'checked' : '' ?>> Destaque na página inicial</label>
      <label class="f f-inline"><span>Ordem</span><input type="number" name="ordem" value="<?= (int)$p['ordem'] ?>" style="width:90px"></label>
    </div>
    <p class="muted small">Preços não são exibidos no site: o cliente solicita o orçamento pelo WhatsApp.</p>
  </section>

  <section class="card">
    <h2>Foto principal</h2>
    <div class="img-box">
      <img src="<?= e(img($p['imagem'], $catSlug)) ?>" alt="" id="prev-main">
    </div>
    <label class="f"><span>Enviar nova foto (JPG, PNG ou WEBP)</span><input type="file" name="imagem" accept="image/jpeg,image/png,image/webp" data-preview="#prev-main"></label>
    <?php if ($p['imagem']): ?><label class="check"><input type="checkbox" name="remove_imagem"> Remover foto e usar ilustração padrão</label><?php endif; ?>

    <h2 class="mt">Fotos adicionais</h2>
    <?php if ($fotos): ?>
      <div class="thumb-grid">
        <?php foreach ($fotos as $f): ?>
          <div class="thumb-item"><img src="<?= e(img($f['imagem'])) ?>" alt="">
            <button type="submit" name="remove_foto" value="<?= $f['id'] ?>" formnovalidate onclick="return confirm('Remover esta foto?')" title="Remover">×</button></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <label class="f"><span>Adicionar fotos (pode selecionar várias)</span><input type="file" name="fotos[]" accept="image/jpeg,image/png,image/webp" multiple></label>
  </section>

  <div class="form-actions">
    <button class="a-btn a-btn-gold" type="submit">Salvar produto</button>
    <?php if ($id && $p['ativo']): ?><a href="<?= url('produto.php?p=' . urlencode(q('SELECT slug FROM produtos WHERE id=?', [$id])->fetchColumn())) ?>" target="_blank" class="a-link">Ver no site ↗</a><?php endif; ?>
  </div>
</form>
<?php admin_footer(); ?>
