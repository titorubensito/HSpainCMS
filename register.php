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
    <title><?= $config['site']['name']; ?>: ¡Créditos gratis, VIP y muchos eventos divertidos!</title>
    <link rel="stylesheet" href="<?= $config['cdn']; ?>/css/index.css">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $config['cdn']; ?>/img/favicon/32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $config['cdn']; ?>/img/favicon/16x16.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <script src="https://www.google.com/recaptcha/api.js?render=<?= $config['google']['captcha']['public']; ?>"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="<?= $config['cdn']; ?>/js/register.js"></script>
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
            <div class="logo flex mb-015 center">
                <img src="<?= $config['site']['logo']; ?>" alt="Logo de <?= $config['site']['name']; ?>">
            </div>
            <h1 class="text-white font-brand mb-015" style="font-size: 36px;">¡Bien, vamos a crear tu cuenta!</h1>
            <form id="userRegister" action="<?= $config['api']; ?>/auth/register<?php if(isset($_GET['ref'])){ echo '?ref=' . $_GET['ref']; } ?>" method="POST" class="register-form-wrapper flex-col gap-15" autocomplete="off">
                <div class="box-register aspect-16-9 flex start bg-norepeat"
                    style="background-image: url('<?= $config['cdn']; ?>/img/box-register.png'); width:452px; height: 602px; ">
                    <div class="form-register flex-col gap-10 p-20 ml-5">
                        <h2 class="text-brand font-brand text-xl mb-010">Nombre de usuario</h2>
                        <p class="text-muted text-sm font-sans mb-5">Elige un nombre de usuario único para tu cuenta.
                        </p>
                        <input type="hidden" name="birthday" id="birthday" value="unknown">
                        <input type="text" name="username" placeholder="Escribe tu nombre de usuario..." class="input"
                            required>
                        <h2 class="text-brand font-brand text-xl mb-010">Correo electrónico</h2>
                        <p class="text-muted text-sm font-sans mb-5">Introduce una dirección de correo electrónico
                            válida.</p>
                        <input type="email" name="email" placeholder="Escribe tu correo electrónico..." class="input"
                            required>
                        <h2 class="text-brand font-brand text-xl mb-010">Contraseña</h2>
                        <p class="text-muted text-sm font-sans mb-5">Crea una contraseña segura para proteger tu cuenta.
                        </p>
                        <input type="password" name="password" placeholder="Escribe tu contraseña..." class="input"
                            required>
                        <h2 class="text-brand font-brand text-xl mb-010">Confirmar contraseña</h2>
                        <p class="text-muted text-sm font-sans mb-5">Vuelve a escribir tu contraseña para confirmarla.
                        </p>
                        <input type="password" name="confirm_password" placeholder="Confirma tu contraseña..."
                            class="input" required>
                        <!-- <div class="btn-mediano flex items-center flex-col gap-5 mt-10">
                            <h2 class="text-brand font-brand text-lg mb-0 fit ml-10 mt-5">Captcha</h2>
                        </div> -->
                    </div>
                </div>
                <button type="submit" class="btn btn-login mt-20">Finalizar registro</button>
            </form>
        </div>
        <div class="right flex-col start gap-20" style="margin-top: 150px;">
            <div class="btn-vincular btn flex-col">
                <span class="text-white text-xl font-brand">¿Quieres vincular tu cuenta?</span>
                <span class="text-white text-sm font-sans">¡Elige el método de <b>vinculación</b> para completar el
                    registro!</span>
            </div>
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
                <span class="text-white text-sm font-sans"><b>Importante:</b> nunca debes compartir tus datos
                    con terceras personas. Esto podría poner en riesgo tu cuenta y tu seguridad. ¡Mantén tus datos
                    seguros!</span>
                </span>
            </div>
        </div>
    </div>
    <div class="recep absolute right bottom z-01"></div>
    <div class="barco absolute z-01" style="bottom: 110px"></div>
    <div class="roca2 absolute bottom z-01" style="right: 700px;"></div>
    <div class="jet-sky absolute z-01" style="bottom: 150px; right: 600px;"></div>
    <div class="roca absolute z-01" style="bottom: 150px; right: 400px;"></div>

</body>


</html>
