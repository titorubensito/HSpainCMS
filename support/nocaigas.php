<?php

require_once dirname(__DIR__) . '/layout/header.php';
echo userSession(false);

?>

<div class="me-safety-layout-00005">
        <div class="me-safety-layout-00006">
            <?php $safetySection = 'support'; ?>
            <?php require dirname(__DIR__) . '/layout/safety-tabs.php'; ?>
            <div class="me-safety-layout-00007">
                <div class="me-safety-panel-00042">
                    <div class="me-safety-title-00043"><span>Normativa general</span></div>
                    <div class="me-safety-layout-00044">
                        <div class="me-safety-layout-00045"><img class="img-fluid" width="225" height="243" src="../assets/img/image5.png"></div>
                        <div class="me-safety-layout-00046"><span class="me-safety-copy-00047">¡No caigas ante cualquier amenaza!</span><span class="me-safety-utility-00049">Si alguien intenta hacerte sentir incómodo o sientes miedo ante sus amenazas en <strong>HSpain</strong>, debes informarlo inmediatamente ante un miembro del equipo staff o moderador del hotel.</span></div>
                    </div>
                </div>
                <div class="me-safety-layout-00050">
                    <?php require dirname(__DIR__) . '/layout/support-menu.php'; ?>
                    <div class="me-safety-panel-00058">
                        <div class="me-safety-panel-00059">
                            <div class="me-safety-panel-00060"><span class="me-safety-copy-00061"><span class="me-safety-utility-00020">¡El barco más rápido!</span></span></div>
                            <div class="me-safety-panel-00062">
                                <div class="me-safety-panel-00063"><span class="me-safety-deco-00064"><span class="me-safety-utility-00020">¡El evento más esperado!</span></span><span class="me-safety-copy-00065"><span class="me-safety-utility-00066">Hijos de puta me cago en tos vuestros muerrrrrtos&nbsp;</span></span></div>
                                <div class="me-safety-panel-00067"><span class="me-safety-utility-00068">¡Ver más</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php require_once dirname(__DIR__) . '/layout/footer.php'; ?>


