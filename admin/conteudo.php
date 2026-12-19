<?php
require __DIR__ . '/_layout.php';
require __DIR__ . '/_settings_form.php';

$groups = [
    'Banner principal' => [
        'hero_titulo' => ['label' => 'Título', 'max' => 120],
        'hero_destaque' => ['label' => 'Trecho do título em dourado', 'help' => 'Copie exatamente a parte do título que deve aparecer em dourado. Ex.: <b>peças únicas.</b>'],
        'hero_subtitulo' => ['label' => 'Subtítulo', 'type' => 'textarea', 'rows' => 2],
        'hero_imagem' => ['label' => 'Imagem do banner (opcional)', 'type' => 'image', 'help' => 'Sem imagem, o banner mostra a animação da gravação a laser do logotipo. Use uma foto horizontal de boa qualidade.'],
    ],
    'Diferenciais' => [
        'dif1_titulo' => ['label' => 'Diferencial 1 — título'], 'dif1_texto' => ['label' => 'Diferencial 1 — texto', 'type' => 'textarea', 'rows' => 2],
        'dif2_titulo' => ['label' => 'Diferencial 2 — título'], 'dif2_texto' => ['label' => 'Diferencial 2 — texto', 'type' => 'textarea', 'rows' => 2],
        'dif3_titulo' => ['label' => 'Diferencial 3 — título'], 'dif3_texto' => ['label' => 'Diferencial 3 — texto', 'type' => 'textarea', 'rows' => 2],
        'dif4_titulo' => ['label' => 'Diferencial 4 — título'], 'dif4_texto' => ['label' => 'Diferencial 4 — texto', 'type' => 'textarea', 'rows' => 2],
    ],
    'Chamada para contato' => [
        'cta_titulo' => ['label' => 'Título'],
        'cta_texto' => ['label' => 'Texto', 'type' => 'textarea'],
    ],
    'Sobre a empresa' => [
        'sobre_titulo' => ['label' => 'Título'],
        'sobre_texto' => ['label' => 'Texto', 'type' => 'textarea', 'rows' => 7, 'help' => 'Deixe uma linha em branco para separar parágrafos.'],
        'footer_texto' => ['label' => 'Descrição curta no rodapé', 'type' => 'textarea', 'rows' => 2],
    ],
    'Mensagens automáticas do WhatsApp' => [
        'msg_orcamento' => ['label' => 'Botão “Solicitar orçamento”', 'type' => 'textarea', 'rows' => 2],
        'msg_produto' => ['label' => 'Orçamento de um produto', 'type' => 'textarea', 'rows' => 2, 'help' => 'Use <b>{produto}</b> e <b>{categoria}</b>: o site troca pelo produto escolhido.'],
        'msg_personalizar' => ['label' => 'Botão “Personalizar meu produto”', 'type' => 'textarea', 'rows' => 2],
        'msg_ideia' => ['label' => 'Botão “Tenho uma ideia para realizar”', 'type' => 'textarea', 'rows' => 2],
        'msg_atendente' => ['label' => 'Botão “Falar com um atendente”', 'type' => 'textarea', 'rows' => 2],
    ],
    'Google e redes sociais (SEO)' => [
        'meta_descricao' => ['label' => 'Descrição do site', 'type' => 'textarea', 'rows' => 3, 'max' => 300, 'help' => 'Texto que aparece no Google e ao compartilhar o link. Ideal: até 160 caracteres.'],
    ],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        settings_save($groups);
        $new = upload_file($_FILES['hero_imagem'] ?? [], 'site');
        if ($new || isset($_POST['remove_hero_imagem'])) {
            delete_upload(setting('hero_imagem') ?: null);
            save_setting('hero_imagem', $new ?? '');
        }
        flash('Textos atualizados.');
    } catch (RuntimeException $ex) {
        flash($ex->getMessage(), 'error');
    }
    redirect('conteudo.php');
}

admin_header('Textos do site', 'conteudo');
?>
<form method="post" enctype="multipart/form-data" class="settings-form">
  <?= csrf_field() ?>
  <?php settings_render($groups); ?>
  <div class="form-actions sticky"><button class="a-btn a-btn-gold">Salvar alterações</button><a href="<?= url('') ?>" target="_blank" class="a-link">Ver página inicial ↗</a></div>
</form>
<?php admin_footer(); ?>
