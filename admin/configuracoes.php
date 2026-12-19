<?php
require __DIR__ . '/_layout.php';
require __DIR__ . '/_settings_form.php';

$groups = [
    'WhatsApp e telefone' => [
        'whatsapp' => ['label' => 'WhatsApp de atendimento *', 'type' => 'phone', 'ph' => '(99) 9 9999-9999', 'help' => 'Todos os botões do site abrem conversa com este número. Informe com DDD; o código do Brasil (55) é adicionado automaticamente.'],
        'telefone' => ['label' => 'Telefone (opcional)', 'type' => 'phone', 'ph' => '(99) 3333-3333'],
    ],
    'Informações comerciais' => [
        'empresa' => ['label' => 'Nome da empresa'],
        'slogan' => ['label' => 'Slogan'],
        'email' => ['label' => 'E-mail', 'type' => 'email'],
        'instagram' => ['label' => 'Instagram (sem @)', 'ph' => 'pmlaserstudio'],
        'endereco' => ['label' => 'Endereço (opcional)', 'help' => 'Deixe em branco se o atendimento não for presencial.'],
        'cidade' => ['label' => 'Cidade / UF'],
        'horario' => ['label' => 'Horário de atendimento'],
        'atendimento_info' => ['label' => 'Informação extra de atendimento', 'type' => 'textarea', 'rows' => 2, 'help' => 'Ex.: formas de pagamento, entregas, prazos médios.'],
    ],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        $_POST['instagram'] = ltrim(trim((string)($_POST['instagram'] ?? '')), '@');
        if (trim((string)($_POST['whatsapp'] ?? '')) === '') throw new RuntimeException('O WhatsApp é obrigatório.');
        settings_save($groups);
        flash('Informações de contato salvas.');
    } catch (RuntimeException $ex) {
        flash($ex->getMessage(), 'error');
    }
    redirect('configuracoes.php');
}

admin_header('Contato e WhatsApp', 'configuracoes');
?>
<form method="post" class="settings-form">
  <?= csrf_field() ?>
  <?php settings_render($groups); ?>
  <div class="form-actions sticky">
    <button class="a-btn a-btn-gold">Salvar</button>
    <?php if (wa_number()): ?><a href="<?= e(wa('atendente')) ?>" target="_blank" class="a-link">Testar link do WhatsApp ↗</a><?php endif; ?>
  </div>
</form>
<?php admin_footer(); ?>
