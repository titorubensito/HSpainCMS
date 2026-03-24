<?php

$correctItems = [
    ['slug' => 'parajugar', 'label' => '· Para jugar con amigos'],
    ['slug' => 'parahablar', 'label' => '· Para hablar con amigos'],
    ['slug' => 'creatuespacio', 'label' => '· Crea tu espacio personal'],
    ['slug' => 'ayudaraotros', 'label' => '· Ayudar a otros']
];

$incorrectItems = [
    ['slug' => 'apuestasilegales', 'label' => '· Apuestas ilegales'],
    ['slug' => 'aprovecharse', 'label' => '· Aprovecharse del usuario'],
    ['slug' => 'cibersexo', 'label' => '· Tener cibersexo'],
    ['slug' => 'estafas', 'label' => '· Estafas']
];

$currentRulePage = basename($_SERVER['PHP_SELF'], '.php');

?>
<div class="me-safety-surface-00051">
    <div class="me-safety-layout-00052"><span class="me-safety-copy-00053">¡Es correcto!</span></div>
    <div class="me-safety-layout-00054">
        <?php foreach ($correctItems as $item): ?>
            <a href="<?= $config['site']['url']; ?>/reglamento/<?= $item['slug']; ?>" style="text-decoration: none;">
                <div class="<?= $currentRulePage === $item['slug'] ? 'me-safety-panel-00055' : 'me-safety-panel-00057'; ?>">
                    <span class="me-safety-utility-00056"><?= $item['label']; ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>
<div class="me-safety-surface-00051">
    <div class="me-safety-layout-00052"><span class="me-safety-copy-00053">¡No es correcto!</span></div>
    <div class="me-safety-layout-00054">
        <?php foreach ($incorrectItems as $item): ?>
            <a href="<?= $config['site']['url']; ?>/reglamento/<?= $item['slug']; ?>" style="text-decoration: none;">
                <div class="<?= $currentRulePage === $item['slug'] ? 'me-safety-panel-00055' : 'me-safety-panel-00057'; ?>">
                    <span class="me-safety-utility-00056"><?= $item['label']; ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>
