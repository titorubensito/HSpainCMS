<?php

if (!isset($safetySection)) {
    $safetySection = 'support';
}

$isSupport = $safetySection === 'support';
$supportClass = $isSupport ? 'me-safety-panel-00075' : 'me-safety-panel-00038';
$rulesClass = $isSupport ? 'me-safety-panel-00076' : 'me-safety-panel-00041';

?>
<div class="me-safety-layout-00037">
    <a href="<?= $config['site']['url']; ?>/support/protejasusdatos" style="text-decoration: none;">
        <div class="<?= $supportClass; ?>">
            <div class="me-safety-layout-00039"><span class="me-safety-copy-00040"><span class="me-safety-utility-00020">Soporte</span></span></div>
        </div>
    </a>
    <a href="<?= $config['site']['url']; ?>/reglamento/parajugar" style="text-decoration: none;">
        <div class="<?= $rulesClass; ?>">
            <div class="me-safety-layout-00039"><span class="me-safety-copy-00040"><span class="me-safety-utility-00020">Reglamento</span></span></div>
        </div>
    </a>
</div>
