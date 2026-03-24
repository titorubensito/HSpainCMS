<?php

$supportItems = [
    ['slug' => 'protejasusdatos', 'label' => '· Proteja sus datos personales'],
    ['slug' => 'proteja', 'label' => '· Proteja su privacidad'],
    ['slug' => 'nosedeje', 'label' => '· No se deje intimidar por los demás'],
    ['slug' => 'tusamigos', 'label' => '· Tus amigos se quedan en pixeles'],
    ['slug' => 'nocaigas', 'label' => '· No caigas ante cualquier amenaza'],
    ['slug' => 'nuncaenviesfoto', 'label' => '· Nunca envíes fotos por aquí']
];

$currentSupportPage = basename($_SERVER['PHP_SELF'], '.php');

?>
<div class="me-safety-surface-00077">
    <div class="me-safety-layout-00052"><span class="me-safety-copy-00053">Menú de soporte</span></div>
    <div class="me-safety-layout-00054">
        <?php foreach ($supportItems as $item): ?>
            <a href="<?= $config['site']['url']; ?>/support/<?= $item['slug']; ?>" style="text-decoration: none;">
                <div class="<?= $currentSupportPage === $item['slug'] ? 'me-safety-panel-00055' : 'me-safety-panel-00057'; ?>">
                    <span class="me-safety-utility-00056"><?= $item['label']; ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>
