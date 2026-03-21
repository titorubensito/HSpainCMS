<?php

    require_once __DIR__ . '/inc/core.php';
    // if(isset($_SESSION['id'])){
    //     header("Location: " . $config['site']['url'] . '/me');
    //     exit;
    // }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>En mantenimiento</title>
    <link rel="stylesheet" href="<?= $config['cdn']; ?>/css/mantenimiento.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;900&display=swap" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js?render=<?= $config['google']['captcha']['public']; ?>"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="<?= $config['cdn']; ?>/js/index.js"></script>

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
    <div class="logo">
        <img src="<?= $config['site']['logo']; ?>" alt="Logo de <?= $config['site']['name']; ?>">
    </div>
    <div class="box-mantenimiento">
        <div class="mantenimiento-info">
            <h1>¡Saludos tripulante!</h1>
            <p>Lo sentimos, por el momento <b><?= $config['site']['name']; ?></b> se encuentra en mantenimiento.
            Trabajamos diariamente creando e innovando para ofrecer lo mejor a todos
            nuestros usuarios... <b>¡Pronto estaremos de vuelta, nos vemos!</b>
            </p>

            <p>Puedes unirte a nuestro servidor oficial</p>
            <div class="discord">
                <a href="<?= $config['social']['discord']; ?>" target="_blank" rel="noopener noreferrer">
                    Unirme al servidor de Discord <img src="<?= $config['cdn']; ?>/img/discord.png" alt="Discord">
                </a>
            </div>
        </div>
        <div class="mantenimiento-form">
            <form id="userLogin" action="<?= $config['api']; ?>/auth/login" method="POST" autocomplete="off" class="box-sesion">
                <h2>Nombre de usuario</h2>
                <p>Autentico e irremplazable.</p>
                <input type="text" name="username" placeholder="Escribe tu nombre de usuario..." class="input" required>
                <h2>Contraseña</h2>
                <p>Nunca debes olvidarla.</p>
                <input type="password" name="password" placeholder="Escribe tu contraseña..." class="input" required>
                <p>Recordarme la próxima vez</p>
                <button type="submit">Iniciar sesión</button>
            </form>
        </div>
    </div>
    <div class="barco"></div>
    <div class="lancha"></div>
    <div class="isla"></div>

    <script>
        document.addEventListener('contextmenu', (e) => e.preventDefault());

        document.addEventListener('keydown', (e) => {
            if (e.key === 'F12') {
                e.preventDefault();
                return false;
            }
            if (e.ctrlKey && e.shiftKey && e.key === 'I') {
                e.preventDefault();
                return false;
            }
            if (e.ctrlKey && e.shiftKey && e.key === 'C') {
                e.preventDefault();
                return false;
            }
            if (e.ctrlKey && e.shiftKey && e.key === 'J') {
                e.preventDefault();
                return false;
            }
            if (e.ctrlKey && e.key === 'u') {
                e.preventDefault();
                return false;
            }
            if (e.ctrlKey && e.key === 'i') {
                e.preventDefault();
                return false;
            }
        });

        // Deteccion de DevTools solo en desktop
        function isMobileDevice() {
            return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        }

        if (!isMobileDevice()) {
            let devtools = { open: false };
            const threshold = 300;

            setInterval(() => {
                if (window.outerWidth - window.innerWidth > threshold ||
                    window.outerHeight - window.innerHeight > threshold) {
                    if (!devtools.open) {
                        devtools.open = true;
                        console.clear();
                        console.log('%c⚠️ AVISO', 'color: red; font-size: 20px; font-weight: bold;');
                        console.log('%cNo deberias estar aqui', 'color: red; font-size: 14px;');
                        document.body.innerHTML = '<h1 style="display: flex; justify-content: center; align-items: center; height: 100vh; color: red; font-family: Arial;">No esta permitido acceder a las herramientas de desarrollador</h1>';
                    }
                } else {
                    devtools.open = false;
                }
            }, 500);
        }
    </script>
</body>
</html>