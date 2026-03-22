<?php

    require_once dirname(__DIR__, 1) . '/inc/core.php';

?>
<!DOCTYPE html>
<html data-bs-theme="light" lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title><?= $config['site']['name']; ?></title>
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $config['cdn']; ?>/img/favicon/32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $config['cdn']; ?>/img/favicon/16x16.png">
    <link rel="stylesheet" href="<?= $config['cdn']; ?>/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $config['cdn']; ?>/css/styles.min.css">
    <link rel="stylesheet" href="<?= $config['cdn']; ?>/css/me.css?c=<?= time(); ?>">
    <script src="<?= $config['cdn']; ?>/bootstrap/js/bootstrap.min.js"></script>
</head>

<body>

    <?php require_once 'menu.php'; ?>

    <!-- WELCOME BAR -->
    <div class="me-welcome-bar">
        <img class="img-fluid welcome-img" width="43" height="28" src="<?= $config['cdn']; ?>/img/welcome.png">
        <span class="welcome-text">
            <strong>¡Bienvenidos! </strong>Es un placer que estés aquí en nuestro Hotel. Se aproxima una ola de muchas actualizaciones y cosas.
        </span>
        <a href="<?= $config['site']['url']; ?>/client" class="btn btn-primary me-btn-enter">
            <strong>¡Entrar ahora!</strong>
            <img class="img-fluid" width="36" height="35" src="<?= $config['cdn']; ?>/img/entrar.png">&nbsp;
        </a>
    </div>