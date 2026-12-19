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
                flash('Item excluído.');
            }
        } else {
            $nome = trim((string)($_POST['nome'] ?? ''));
            if (mb_strlen($nome) < 2) throw new RuntimeException('Informe o nome do item.');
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
            flash('Item salvo.');
        }
    } catch (RuntimeException $ex) {
        flash($ex->getMessage(), 'error');
    }
    redirect('categorias.php');
}

admin_header('O que gravamos', 'categorias');
?>
<p class="muted">Cada item aparece na lista “O que gravamos” da página inicial e abre o WhatsApp com o pedido de orçamento. Os mesmos itens servem para organizar a galeria e o formulário de orçamento.</p>

<div class="cat-admin">
  <?php foreach (categories() as $c): ?>
    <form method="post" enctype="multipart/form-data" class="card cat-row">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= $c['id'] ?>">
      <div class="cat-fields">
        <div class="f-row">
          <label class="f grow"><span>Nome</span><input type="text" name="nome" value="<?= e($c['nome']) ?>" required></label>
          <label class="f"><span>Ordem</span><input type="number" name="ordem" value="<?= (int)$c['ordem'] ?>" style="width:80px"></label>
        </div>
        <label class="f"><span>Descrição (aparece ao lado do nome)</span><input type="text" name="descricao" value="<?= e($c['descricao']) ?>" maxlength="255"></label>
        <div class="cat-actions">
          <span></span>
          <button class="a-btn a-btn-sm a-btn-gold" name="action" value="save">Salvar</button>
          <button class="a-btn a-btn-sm a-btn-danger" name="action" value="delete" formnovalidate onclick="return confirm('Excluir o item “<?= e($c['nome']) ?>”? As fotos da galeria não serão apagadas.')">Excluir</button>
        </div>
      </div>
    </form>
  <?php endforeach; ?>

  <form method="post" enctype="multipart/form-data" class="card cat-row cat-new">
    <?= csrf_field() ?>
    <div class="cat-fields">
      <h2>Novo item</h2>
      <div class="f-row">
        <label class="f grow"><span>Nome</span><input type="text" name="nome" required></label>
        <label class="f"><span>Ordem</span><input type="number" name="ordem" value="<?= count(categories()) + 1 ?>" style="width:80px"></label>
      </div>
      <label class="f"><span>Descrição (aparece ao lado do nome)</span><input type="text" name="descricao" maxlength="255"></label>
      <div class="cat-actions"><button class="a-btn a-btn-gold" name="action" value="save">Adicionar item</button></div>
    </div>
  </form>
</div>
<?php admin_footer(); ?>
