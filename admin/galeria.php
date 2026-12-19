<?php
require __DIR__ . '/_layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'upload') {
            $cat = post_int('categoria_id') ?: null;
            $titulo = trim((string)($_POST['titulo'] ?? ''));
            $n = 0;
            foreach (files_array($_FILES['fotos'] ?? []) as $f) {
                if (!$path = upload_file($f, 'galeria')) continue;
                $n++;
                q('INSERT INTO galeria (categoria_id, titulo, imagem) VALUES (?,?,?)', [$cat, $titulo ?: 'Trabalho realizado', $path]);
            }
            flash($n ? "$n foto(s) adicionada(s) à galeria." : 'Selecione ao menos uma foto.', $n ? 'ok' : 'error');
        } elseif ($action === 'save') {
            q('UPDATE galeria SET titulo=?, descricao=?, categoria_id=?, ordem=? WHERE id=?', [
                trim((string)$_POST['titulo']) ?: 'Trabalho realizado', trim((string)($_POST['descricao'] ?? '')) ?: null, post_int('categoria_id') ?: null, post_int('ordem'), post_int('id'),
            ]);
            flash('Foto atualizada.');
        } elseif ($action === 'delete') {
            $g = q('SELECT imagem FROM galeria WHERE id = ?', [post_int('id')])->fetch();
            if ($g) {
                delete_upload($g['imagem']);
                q('DELETE FROM galeria WHERE id = ?', [post_int('id')]);
                flash('Foto removida da galeria.');
            }
        }
    } catch (RuntimeException $ex) {
        flash($ex->getMessage(), 'error');
    }
    redirect('galeria.php');
}

$items = q('SELECT * FROM galeria ORDER BY ordem, criado_em DESC')->fetchAll();
$catOptions = function (?int $sel): string {
    $h = '<option value="">Sem categoria</option>';
    foreach (categories() as $c) $h .= '<option value="' . $c['id'] . '"' . ($sel === $c['id'] ? ' selected' : '') . '>' . e($c['nome']) . '</option>';
    return $h;
};

admin_header('Galeria de trabalhos', 'galeria');
?>
<form method="post" enctype="multipart/form-data" class="card upload-card">
  <?= csrf_field() ?><input type="hidden" name="action" value="upload">
  <h2>Adicionar fotos</h2>
  <div class="f-row">
    <label class="f grow"><span>Fotos (selecione uma ou várias)</span><input type="file" name="fotos[]" accept="image/jpeg,image/png,image/webp" multiple required></label>
    <label class="f grow"><span>Título</span><input type="text" name="titulo" placeholder="Ex.: Copos para casamento"></label>
    <label class="f"><span>Categoria</span><select name="categoria_id"><?= $catOptions(null) ?></select></label>
    <button class="a-btn a-btn-gold">Enviar</button>
  </div>
  <p class="muted small">Dica: fotos bem iluminadas, com a gravação em primeiro plano, valorizam os detalhes do acabamento.</p>
</form>

<?php if ($items): ?>
  <div class="gal-grid">
    <?php foreach ($items as $g): ?>
      <form method="post" class="card gal-item">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $g['id'] ?>">
        <a href="<?= e(img($g['imagem'])) ?>" target="_blank"><img src="<?= e(img($g['imagem'])) ?>" alt="" loading="lazy"></a>
        <input type="text" name="titulo" value="<?= e($g['titulo']) ?>" aria-label="Título">
        <input type="text" name="descricao" value="<?= e($g['descricao']) ?>" placeholder="Descrição (opcional)" aria-label="Descrição">
        <div class="f-row">
          <select name="categoria_id" aria-label="Categoria"><?= $catOptions($g['categoria_id'] === null ? null : (int)$g['categoria_id']) ?></select>
          <input type="number" name="ordem" value="<?= (int)$g['ordem'] ?>" title="Ordem" style="width:70px">
        </div>
        <div class="gal-actions">
          <button class="a-btn a-btn-sm a-btn-gold" name="action" value="save">Salvar</button>
          <button class="a-btn a-btn-sm a-btn-danger" name="action" value="delete" onclick="return confirm('Remover esta foto da galeria?')">Excluir</button>
        </div>
      </form>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <p class="muted">Nenhuma foto ainda. Enquanto a galeria estiver vazia, o site mostra um convite para seguir o Instagram.</p>
<?php endif; ?>
<?php admin_footer(); ?>
