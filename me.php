<?php

    require_once __DIR__ . '/inc/core.php';
    if(!isset($_SESSION['id'])){
        header("Location: " . $config['site']['url']);
        exit;
    }

?>
<!DOCTYPE html>
<html data-bs-theme="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>HSPAIN</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins&amp;display=swap">
    <link rel="stylesheet" href="assets/css/styles.min.css">
</head>

<body>
    <div class="top-banner">
        <img class="img-fluid" width="21" height="21" src="assets/img/inicio.png">
        <span>
            <strong>¡Bienvenid@ de nuevo tripulante!</strong>
            Acuérdate de verificar que los datos que introduces son en 
            <span class="underline">https://hspain.es&nbsp;</span>
        </span>
    </div>
    <header class="main-header">
        <div class="header-content">
            <img class="img-fluid header-logo" width="230" height="116" src="assets/img/Logo-base-HSP.png">
            <span class="header-subtitle">¡Una nueva aventura nos espera!</span>
        </div>
    </header>
    <ul class="nav nav-tabs nav-tabs-custom">
        <li class="nav-item">
            <a class="nav-link nav-link-custom" href="#">
                <img width="21" height="21" class="img-nav" src="assets/img/inicio.png">
                <span>INICIO</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link nav-link-custom" href="#">
                <img width="27" height="21" class="img-nav" src="assets/img/noticias.png">
                <span>NOTICIAS</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link nav-link-custom" href="#">
                <img width="19" height="19" class="img-nav" src="assets/img/equipo.png">
                <span>EQUIPO</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link nav-link-custom" href="#">
                <img width="18" height="18" class="img-nav" src="assets/img/tienda.png">
                <span>TIENDA</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link nav-link-custom" href="#">
                <img width="22" height="22" class="img-nav" src="assets/img/eventos.png">
                <span>EVENTOS</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link nav-link-custom" href="#">
                <img width="14" height="17" class="img-nav" src="assets/img/tops.png">
                <span>TOP'S</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link nav-link-custom" href="#">
                <img width="14" height="15" class="img-nav" src="assets/img/configuracion.gif">
                <span>&nbsp;NORMATIVA</span>
            </a>
        </li>
    </ul>
    <div class="main-container">
        <div class="content-wrapper">
            <div class="welcome-card">
                <button class="btn btn-primary enter-button" type="button">
                    <span>Entrar a HSpain</span>
                </button>
                <div class="info-bar">
                    <div class="keko-container">
                        <img class="img-fluid keko-avatar" width="29" height="81" src="assets/img/keko.png">
                        <img class="img-fluid" width="60" height="46" src="assets/img/form.png">
                    </div>
                    <div class="user-motto">
                        <img width="17" height="16" src="assets/img/motto.gif">
                        <span><strong><span class="text-black">%User%:</span></strong>&nbsp;%mision%</span>
                    </div>
                    <div class="stat-box credits">
                        <img width="15" height="15" src="assets/img/creditos.png">
                        <span><strong>0&nbsp;</strong>créditos</span>
                    </div>
                    <div class="stat-box diamonds">
                        <img width="15" height="15" src="assets/img/diamante.png">
                        <span>0 diamantes</span>
                    </div>
                    <div class="stat-box pixels">
                        <img width="17" height="17" src="assets/img/pixeles.png">
                        <span>0 cubos</span>
                    </div>
                    <div class="profile-button">
                        <span><strong>MI PERFIL</strong></span>
                    </div>
                </div>
            </div>
            <div class="news-card">
                <div class="card-header-wrapper">
                    <div class="card-header-dark">
                        <img class="img-fluid" width="26" height="32" src="assets/img/notif.png">
                        <span><strong>Últimas noticias</strong></span>
                    </div>
                </div>
                <div class="news-content">
                    <span>¡Primera semana de HSpain!</span>
                    <button class="btn btn-primary read-more-button" type="button">Leer más...</button>
                </div>
            </div>
            <div class="events-card">
                <div class="card-header-wrapper">
                    <div class="card-header-dark">
                        <img class="img-fluid" width="25" height="31" src="assets/img/v24_2.gif">
                        <span><strong>Eventos automáticos del mes</strong></span>
                    </div>
                </div>
                <div class="event-item">
                    <div><img width="41" height="39" src="assets/img/4.png"></div>
                    <div class="event-item-content">
                        <span class="event-title">Nombre de la sala...</span>
                        <span class="event-info">
                            Finaliza el 00/00/0000...&nbsp;
                            <span class="event-link">¡Entrar a la sala!</span>
                        </span>
                    </div>
                </div>
                <div class="event-item">
                    <div><img width="35" height="35" src="assets/img/task.png"></div>
                    <div class="event-item-content">
                        <span class="event-title">Nombre de la sala...</span>
                        <span class="event-info">
                            Finaliza el 00/00/0000...&nbsp;
                            <span class="event-link">¡Entrar a la sala!</span>
                        </span>
                    </div>
                </div>
                <div class="event-item">
                    <div><img width="40" height="38" src="assets/img/2.png"></div>
                    <div class="event-item-content">
                        <span class="event-title">Nombre de la sala...</span>
                        <span class="event-info">
                            Finaliza el 00/00/0000...&nbsp;
                            <span class="event-link">¡Entrar a la sala!</span>
                        </span>
                    </div>
                </div>
                <div class="event-item">
                    <div><img width="38" height="40" src="assets/img/5.png"></div>
                    <div class="event-item-content">
                        <span class="event-title">Nombre de la sala...</span>
                        <span class="event-info">
                            Finaliza el 00/00/0000...&nbsp;
                            <span class="event-link">¡Entrar a la sala!</span>
                        </span>
                    </div>
                </div>
            </div>
            <div class="achievements-card">
                <div class="card-header-wrapper">
                    <div class="card-header-dark">
                        <img class="img-fluid" width="32" height="30" src="assets/img/Image%201173.png">
                        <span><strong>Logros diarios</strong></span>
                    </div>
                </div>
                <div class="achievements-grid">
                    <div class="achievement-item completed">
                        <div><img width="36" height="35" src="assets/img/1.png"></div>
                        <div class="achievement-item-content">
                            <span class="achievement-title">Nuevos tripulantes</span>
                            <span class="achievement-progress">¡Llama a tus amigos! (3/3)</span>
                        </div>
                    </div>
                    <div class="achievement-item incomplete">
                        <div><img width="35" height="35" src="assets/img/task.png"></div>
                        <div class="achievement-item-content">
                            <span class="achievement-title">Completa 3 misiones</span>
                            <span class="achievement-progress">Misiones completas (2/3)</span>
                        </div>
                    </div>
                    <div class="achievement-item incomplete">
                        <div><img width="40" height="38" src="assets/img/2.png"></div>
                        <div class="achievement-item-content">
                            <span class="achievement-title">Gana 2 eventos</span>
                            <span class="achievement-progress">¡Participa para ganar!&nbsp;(0/2)</span>
                        </div>
                    </div>
                    <div class="achievement-item incomplete">
                        <div><img width="36" height="39" src="assets/img/3.png"></div>
                        <div class="achievement-item-content">
                            <span class="achievement-title">Completa 10 horas</span>
                            <span class="achievement-progress">Horas en línea (9/10)</span>
                        </div>
                    </div>
                    <div class="achievement-item completed">
                        <div><img width="41" height="39" src="assets/img/4.png"></div>
                        <div class="achievement-item-content">
                            <span class="achievement-title">¡Haz nuevos amigos!</span>
                            <span class="achievement-progress">¡Crea nuevos amigos! (5/5)</span>
                        </div>
                    </div>
                    <div class="achievement-item completed">
                        <div><img width="38" height="40" src="assets/img/5.png"></div>
                        <div class="achievement-item-content">
                            <span class="achievement-title">Envía 3 regalos</span>
                            <span class="achievement-progress">Una sorpresa amiga (3/3)</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="friends-card">
                <div class="card-header-wrapper">
                    <div class="card-header-dark">
                        <img class="img-fluid" width="32" height="33" src="assets/img/Image%201418.png">
                        <span><strong>Mis amigos</strong></span>
                    </div>
                </div>
                <div class="friends-grid">
                    <div class="friend-avatar">
                        <img width="29" height="40" src="assets/img/kekocabesa.png">
                    </div>
                    <div class="friend-avatar">
                        <img width="29" height="40" src="assets/img/kekocabesa.png">
                    </div>
                    <div class="friend-avatar">
                        <img width="29" height="40" src="assets/img/kekocabesa.png">
                    </div>
                    <div class="friend-avatar">
                        <img width="29" height="40" src="assets/img/kekocabesa.png">
                    </div>
                    <div class="friend-avatar">
                        <img width="29" height="40" src="assets/img/kekocabesa.png">
                    </div>
                    <div class="friend-avatar">
                        <img width="29" height="40" src="assets/img/kekocabesa.png">
                    </div>
                </div>
            </div>
            <div class="badges-card">
                <div class="card-header-wrapper">
                    <div class="card-header-dark">
                        <img class="img-fluid" width="32" height="32" src="assets/img/Image%201718.png">
                        <span><strong>Mis placas</strong></span>
                    </div>
                </div>
                <div class="badges-grid">
                    <div class="badge-slot"></div>
                    <div class="badge-slot"></div>
                    <div class="badge-slot"></div>
                    <div class="badge-slot"></div>
                    <div class="badge-slot"></div>
                    <div class="badge-slot"></div>
                    <div class="badge-slot"></div>
                    <div class="badge-slot"></div>
                    <div class="badge-slot"></div>
                    <div class="badge-slot"></div>
                    <div class="badge-slot"></div>
                    <div class="badge-slot"></div>
                </div>
            </div>
        </div>
    </div>
    <footer>
        <footer class="footer-custom text-center py-4">
            <div class="container">
                <div class="row row-cols-1 row-cols-lg-3 footer-row">
                    <div class="col">
                        <p class="text-body my-2">
                            <span class="footer-text">HSpain © 2026&nbsp;</span>
                        </p>
                    </div>
                    <div class="col">
                        <ul class="list-inline my-2"></ul>
                    </div>
                    <div class="col">
                        <p class="text-body my-2">
                            <span class="footer-text">Hecho con&nbsp;❤️ por tu pare</span>
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    </footer>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
</body>

</html>