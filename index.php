<?php

    require_once __DIR__ . '/inc/core.php';
    if(isset($_SESSION['id'])){
        header("Location: " . $config['site']['url'] . '/me');
        exit;
    }

?>

<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $config['site']['name']; ?> - <?= $config['site']['desc']; ?></title>
    <link rel="stylesheet" href="<?= $config['cdn']; ?>/css/index.css">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $config['cdn']; ?>/img/favicon/32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $config['cdn']; ?>/img/favicon/16x16.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <script src="https://www.google.com/recaptcha/api.js?render=<?= $config['google']['captcha']['public']; ?>"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= $config['cdn']; ?>/js/index.js?c=<?= time() ;?>"></script>
    <!-- <script src="<?= $config['cdn']; ?>/js/devtools.js"></script> -->
</head>

<body>
    <script>
        const publicSiteKey = '<?= $config['google']['captcha']['public']; ?>'; 
        const notyf = new Notyf({
            duration: 2000,
            position: {
                x: 'center',
                y: 'bottom'
            }
        });
    </script>
    <div class="container flex space-between gap-40">
        <div class="left flex-col gap-20">
            <div class="logo flex center">
                <img src="<?= $config['site']['logo']; ?>" alt="Logo de <?= $config['site']['name']; ?>">
            </div>
            <form id="userLogin" action="<?= $config['api']; ?>/auth/login" method="POST" class="login-form-wrapper flex-col gap-15" autocomplete="off">
                <div class="box-login aspect-16-9 flex start bg-norepeat"
                    style="background-image: url('<?= $config['cdn']; ?>/img/box-login.png'); width:452px; height: 257px; ">
                    <div class="form-login flex-col gap-10 p-20 ml-5">
                        <h2 class="text-brand font-brand text-xl mb-010">Nombre de usuario</h2>
                        <p class="text-muted text-sm font-sans mb-5">Escribe tu nombre de usuario e inicia sesión.</p>
                        <input type="text" name="username" placeholder="Escribe tu nombre de usuario..." class="input" required>

                        <h2 class="text-brand font-brand text-xl mb-010">Contraseña</h2>
                        <p class="text-muted text-sm font-sans mb-5">Escribe tu contraseña para iniciar sesión.</p>
                        <input type="password" name="password" placeholder="Escribe tu contraseña..." class="input" required>

                        <!-- <a href="#" class="text-muted text-xs" style="text-decoration: underline;">¿Olvidaste tu
                            contraseña?</a> -->
                        <a href="#" id="btn-olvide-pass" class="text-muted text-xs" style="text-decoration: underline;">¿Olvidaste tu contraseña?</a>
                    </div>
                </div>

                <button type="submit" class="btn btn-login">Iniciar sesión</button>

            </form>
        </div>


        <div class="right flex-col center gap-20">

            <div onclick="window.location.href='<?= $config['site']['url']; ?>/user/register';return false;" class="btn-register btn">¡Crear una cuenta!</div>

            <div class="social flex center gap-5">
                <div class="btn-facebook btn text-lg flex center gap-5 disabled">
                    <img src="<?= $config['cdn']; ?>/img/facebook.png" alt="Facebook">
                    Facebook
                </div>
                <div class="btn-google btn text-lg flex center gap-5 disabled">
                    <img src="<?= $config['cdn']; ?>/img/google.png" alt="Google">
                    Google
                </div>
                <div class="btn-discord btn text-lg flex center gap-5 disabled">
                    <img src="<?= $config['cdn']; ?>/img/discord.png" alt="Discord">
                    Discord
                </div>
            </div>

            <div class="frank mb-015 ">
                <img src="<?= $config['cdn']; ?>/img/tripulante.png" alt="Frank" style="position: absolute;">
                <div class="bocadillo" style="justify-self: flex-end;">
                    <p><b>Tripulante:</b> ¡Hola capitán, soy nuevo! ¿De qué se trata este lugar?</p>
                </div>
                <img src="<?= $config['cdn']; ?>/img/capitan.png" alt="Capitán" style="float: right;">

                <div class="bocadillo">
                    <p><b>Capitán:</b> ¡Hola tripulante! Déjame que te explique que es este lugar...</p>
                </div>
                <div class="bocadillo" style="padding: 5px;">
                    <p>Es un mundo virtual donde podrás hacer nuevos amigos, construir tu propia sala, bailar y muchas
                        más cosas.
                        <b style="font-family: sans-serif; font-size: 14px; font-weight: bolder;">¡Regístrate ahora!</b>
                    </p>
                </div>
            </div>

            <span class="text-white font-brand text-2xl start mb-015">Noticias y novedades</span>

            <!-- <div class="news">
                <div class="news-item" style="background-image: url('<?= $config['cdn']; ?>/img/header-noticias.png');">
                    <span class="title mb-020">¡Saludos tripulantes!</span>
                    <span class="desc font-sans">Es un placer verte disfrutar en nuestro hotel,
                        te invitamos a participar en nuestros eventos y disfrutar
                        de las novedades.</span>
                    <div class="info flex bg-black-50" style="justify-self: flex-end;">
                        <span class="autor font-sans">- Administracion</span>
                        <span class="read-more font-sans" style="margin-left:auto; text-decoration: underline;">Leer
                            más</span>
                    </div>
                </div>
            </div> -->
            <?php
                $news_data = get_json_data($json['news']);
                $latest_news = $news_data[0] ?? null;
            ?>

            <div class="news">
                <?php if ($latest_news): ?>
                    <div class="news-item" style="background-image: url('<?= htmlspecialchars($latest_news['image'] ?: 'https://placehold.co/600x252?text=' . $config['site']['name']); ?>');">
                        <span class="title mb-020"><?= htmlspecialchars($latest_news['title']); ?></span>
                        <span class="desc font-sans">
                            <?= htmlspecialchars($latest_news['short_story']); ?>
                        </span>
                        <div class="info flex bg-black-50" style="justify-self: flex-end; align-items: center; width: 100%;">
                            <span class="autor font-sans">- <?= htmlspecialchars($latest_news['author']); ?></span>
                            <a href="<?= $config['site']['url']; ?>/noticias/<?= htmlspecialchars($latest_news['slug']); ?>" 
                            class="read-more font-sans" 
                            style="margin-left:auto; text-decoration: underline; color: #fff;">
                                Leer más
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="news-item" style="background-image: url('<?= $config['cdn']; ?>/img/header-noticias.png');">
                        <span class="title mb-020">¡Bienvenidos a <?= $config['site']['name']; ?>!</span>
                        <span class="desc font-sans">Estamos preparando grandes novedades y eventos para ti. ¡Mantente atento a esta sección!</span>
                        <div class="info flex bg-black-50" style="justify-self: flex-end; align-items: center; width: 100%;">
                            <span class="autor font-sans">- <?= $config['site']['name']; ?></span>
                            <a 
                            class="read-more font-sans" 
                            style="margin-left:auto; opacity: 0.6; font-size: 0.8rem;text-decoration:none;">
                                Próximamente
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
    <div class="playa absolute left bottom z-01"></div>
    <div class="barco absolute left z-02" style="bottom: 100px;"></div>
    <div class="surfer absolute z-01" style="bottom: 100px; right: 100px;"></div>
    <div class="bañista absolute z-01" style="bottom: 160px; left: 650px;"></div>

</body>

</html>
