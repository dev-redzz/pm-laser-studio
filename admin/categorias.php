<?php
require __DIR__ . '/_layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = post_int('id');
    $action = $_POST['action'] ?? 'save';
    try {
        if ($action === 'delete') {
            $c = q('SELECT imagem FROM categorias WHERE id = ?', [$id])->fetch();
            if ($c) {
                delete_upload($c['imagem']);
                q('DELETE FROM categorias WHERE id = ?', [$id]);
                flash('Categoria excluída. Os produtos dela ficaram sem categoria.');
            }
        } else {
            $nome = trim((string)($_POST['nome'] ?? ''));
            if (mb_strlen($nome) < 2) throw new RuntimeException('Informe o nome da categoria.');
            $desc = trim((string)($_POST['descricao'] ?? ''));
            $ordem = post_int('ordem');
            $img = upload_file($_FILES['imagem'] ?? [], 'categorias');
            if ($id) {
                $old = q('SELECT imagem FROM categorias WHERE id = ?', [$id])->fetchColumn();
                if ($img || isset($_POST['remove_imagem'])) delete_upload($old ?: null); else $img = $old ?: null;
                q('UPDATE categorias SET nome=?, descricao=?, ordem=?, imagem=? WHERE id=?', [$nome, $desc, $ordem, $img, $id]);
            } else {
                q('INSERT INTO categorias (nome, slug, descricao, ordem, imagem) VALUES (?,?,?,?,?)', [$nome, unique_slug('categorias', $nome), $desc, $ordem, $img]);
            }
            flash('Categoria salva.');
        }
    } catch (RuntimeException $ex) {
        flash($ex->getMessage(), 'error');
    }
    redirect('categorias.php');
}

admin_header('Categorias', 'categorias');
?>
<p class="muted">As categorias organizam o catálogo e a galeria. A imagem de capa aparece na página inicial; sem imagem, o site usa a ilustração padrão da categoria.</p>

<div class="cat-admin">
  <?php foreach (categories() as $c): ?>
    <form method="post" enctype="multipart/form-data" class="card cat-row">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= $c['id'] ?>">
      <label class="cat-img" title="Trocar imagem de capa">
        <img src="<?= e(img($c['imagem'], $c['slug'])) ?>" alt="" id="cimg<?= $c['id'] ?>">
        <input type="file" name="imagem" accept="image/jpeg,image/png,image/webp" data-preview="#cimg<?= $c['id'] ?>">
        <span>Trocar capa</span>
      </label>
      <div class="cat-fields">
        <div class="f-row">
          <label class="f grow"><span>Nome</span><input type="text" name="nome" value="<?= e($c['nome']) ?>" required></label>
          <label class="f"><span>Ordem</span><input type="number" name="ordem" value="<?= (int)$c['ordem'] ?>" style="width:80px"></label>
        </div>
        <label class="f"><span>Descrição curta</span><input type="text" name="descricao" value="<?= e($c['descricao']) ?>" maxlength="255"></label>
        <div class="cat-actions">
          <span class="muted small"><?= (int)$c['total'] ?> produto(s) ativo(s)</span>
          <?php if ($c['imagem']): ?><label class="check small"><input type="checkbox" name="remove_imagem"> remover capa</label><?php endif; ?>
          <button class="a-btn a-btn-sm a-btn-gold" name="action" value="save">Salvar</button>
          <button class="a-btn a-btn-sm a-btn-danger" name="action" value="delete" formnovalidate onclick="return confirm('Excluir a categoria “<?= e($c['nome']) ?>”? Os produtos não serão apagados.')">Excluir</button>
        </div>
      </div>
    </form>
  <?php endforeach; ?>

  <form method="post" enctype="multipart/form-data" class="card cat-row cat-new">
    <?= csrf_field() ?>
    <label class="cat-img"><img src="<?= url('assets/img/placeholders/padrao.svg') ?>" alt="" id="cimg0"><input type="file" name="imagem" accept="image/jpeg,image/png,image/webp" data-preview="#cimg0"><span>Imagem de capa</span></label>
    <div class="cat-fields">
      <h2>Nova categoria</h2>
      <div class="f-row">
        <label class="f grow"><span>Nome</span><input type="text" name="nome" required></label>
        <label class="f"><span>Ordem</span><input type="number" name="ordem" value="<?= count(categories()) + 1 ?>" style="width:80px"></label>
      </div>
      <label class="f"><span>Descrição curta</span><input type="text" name="descricao" maxlength="255"></label>
      <div class="cat-actions"><button class="a-btn a-btn-gold" name="action" value="save">Adicionar categoria</button></div>
    </div>
  </form>
</div>
<?php admin_footer(); ?>
