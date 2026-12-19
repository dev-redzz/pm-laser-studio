<?php
function settings_save(array $groups): void
{
    foreach ($groups as $fields) {
        foreach ($fields as $key => $f) {
            if (($f['type'] ?? 'text') === 'image') continue;
            $v = trim((string)($_POST[$key] ?? ''));
            if (($f['type'] ?? '') === 'phone' && $v !== '' && strlen(digits($v)) < 10) throw new RuntimeException($f['label'] . ': informe o número com DDD.');
            save_setting($key, mb_substr($v, 0, $f['max'] ?? 5000));
        }
    }
}

function settings_render(array $groups): void
{
    foreach ($groups as $title => $fields): ?>
      <section class="card">
        <h2><?= e($title) ?></h2>
        <?php foreach ($fields as $key => $f): $type = $f['type'] ?? 'text'; $val = setting($key); ?>
          <?php if ($type === 'image'): ?>
            <div class="f">
              <span><?= e($f['label']) ?></span>
              <?php if ($val): ?><img src="<?= e(img($val)) ?>" alt="" class="setting-img"><label class="check small"><input type="checkbox" name="remove_<?= $key ?>"> Remover imagem</label><?php endif; ?>
              <input type="file" name="<?= $key ?>" accept="image/jpeg,image/png,image/webp">
            </div>
          <?php elseif ($type === 'textarea'): ?>
            <label class="f"><span><?= e($f['label']) ?></span><textarea name="<?= $key ?>" rows="<?= $f['rows'] ?? 3 ?>"><?= e($val) ?></textarea></label>
          <?php else: ?>
            <label class="f"><span><?= e($f['label']) ?></span><input type="<?= $type === 'email' ? 'email' : ($type === 'phone' ? 'tel' : 'text') ?>" name="<?= $key ?>" value="<?= e($val) ?>" placeholder="<?= e($f['ph'] ?? '') ?>"></label>
          <?php endif; ?>
          <?php if (!empty($f['help'])): ?><p class="help"><?= $f['help'] ?></p><?php endif; ?>
        <?php endforeach; ?>
      </section>
    <?php endforeach;
}
