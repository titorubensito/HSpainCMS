<?php

require_once dirname(__DIR__) . '/layout/header.php';
echo userSession(false);

?>

<div class="me-safety-layout-00005">
        <div class="me-safety-layout-00006">
            <?php $safetySection = 'rules'; ?>
            <?php require dirname(__DIR__) . '/layout/safety-tabs.php'; ?>
            <div class="me-safety-layout-00007">
                <div class="me-safety-panel-00042">
                    <div class="me-safety-title-00043"><span>Reglamento general</span></div>
                    <div class="me-safety-layout-00044">
                        <div class="me-safety-layout-00045"><img class="img-fluid" width="202" height="173" src="../assets/img/imagen1.png"></div>
                        <div class="me-safety-layout-00046"><span class="me-safety-copy-00047">¡Para jugar con amigos!<span class="me-safety-title-00048"><img class="img-fluid" width="34" height="34" src="../assets/img/correcto.png">&nbsp;Es correcto</span></span><span class="me-safety-utility-00049">Juega con tus amigos, diviértete, HSpain es un lugar seguro para crear tus propias salas, tus juegos y conocer muchas personas... ¡Baila, goza y disfruta dentro del hotel!</span></div>
                    </div>
                </div>
                <div class="me-safety-layout-00050">
                    <?php require dirname(__DIR__) . '/layout/rules-menu.php'; ?>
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


