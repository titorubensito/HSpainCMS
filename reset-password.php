<?php
    require_once __DIR__ . '/inc/core.php';
    if(isset($_SESSION['id'])){
        header("Location: " . $config['site']['url'] . '/me');
        exit;
    }

    $token = $_GET['token'] ?? '';
    $isValidToken = false;

    if (!empty($token)) {
        $stmt = $conn->prepare("SELECT id FROM users_password_resets WHERE token = ? AND used = '0' AND expires_at > ? LIMIT 1");
        $stmt->execute([$token, time()]);
        if ($stmt->fetch()) {
            $isValidToken = true;
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña - <?php echo $config['site']['name']; ?></title>
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $config['cdn']; ?>/img/favicon/32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $config['cdn']; ?>/img/favicon/16x16.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js?render=<?php echo $config['google']['captcha']['public']; ?>"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #334155;
        }

        .container {
            text-align: center;
            padding: 2.5rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 450px;
        }

        .icon-header {
            font-size: 60px;
            color: #007bff;
            margin-bottom: 15px;
            animation: float 4s ease-in-out infinite;
        }

        .title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #1e293b;
        }

        .description {
            font-size: 15px;
            color: #64748b;
            margin-bottom: 25px;
        }

        /* Formulario Estilizado */
        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #475569;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.2s;
            outline: none;
        }

        input:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }

        .btn-action {
            width: 100%;
            background-color: #007bff;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 123, 255, 0.2);
        }

        .btn-action:hover {
            background-color: #0056b3;
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(0, 123, 255, 0.2);
        }

        .btn-action:disabled {
            background-color: #94a3b8;
            cursor: not-allowed;
            transform: none;
        }

        .link-back {
            display: inline-block;
            margin-top: 20px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }

        .link-back:hover { color: #007bff; }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body>

    <div class="container">
        <?php if ($isValidToken): ?>
            <div class="icon-header">
                <img src="<?= $config['site']['logo']; ?>" alt="Logo de <?php echo $config['site']['name']; ?>">
            </div>
            <h1 class="title">Nueva Contraseña</h1>
            <p class="description">Por seguridad, elige una clave que no hayas usado antes.</p>
            
            <form id="formChangePassword">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                
                <div class="form-group">
                    <label>Nueva Contraseña</label>
                    <input type="password" name="password" id="password" required placeholder="Mínimo 6 caracteres">
                </div>

                <div class="form-group">
                    <label>Confirmar Contraseña</label>
                    <input type="password" name="confirm_password" id="confirm_password" required placeholder="Repite tu contraseña">
                </div>

                <button type="submit" class="btn-action" id="btnSubmit">Actualizar Contraseña</button>
            </form>

        <?php else: ?>
            <div class="icon-header" style="color: #ef4444;">⚠️</div>
            <h1 class="title">Enlace Inválido</h1>
            <p class="description">El token de recuperación ha expirado o ya ha sido utilizado.</p>
            <a href="<?= $config['site']['url']; ?>" class="btn-action" style="text-decoration: none; display: block;">Volver al Inicio</a>
        <?php endif; ?>
        
        <a href="<?= $config['site']['url']; ?>" class="link-back">← Volver al login</a>
    </div>

    <script>
    const notyf = new Notyf({ duration: 4000, position: { x: 'right', y: 'top' } });

    $(document).ready(function() {
        $('#formChangePassword').on('submit', function(e) {
            e.preventDefault();
            
            const btn = $('#btnSubmit');
            const password = $('#password').val();
            const confirm = $('#confirm_password').val();

            // Validaciones básicas
            if(password.length < 6) {
                return notyf.error('La contraseña debe tener al menos 6 caracteres');
            }

            if(password !== confirm) {
                return notyf.error('Las contraseñas no coinciden');
            }

            btn.prop('disabled', true).text('Procesando...');

            // Definimos la función que envía el AJAX para no repetir código
            const sendForm = (captchaToken = '') => {
                $.ajax({
                    url: '<?= $config['api']; ?>/auth/change-password',
                    type: 'POST',
                    data: $('#formChangePassword').serialize() + '&g-recaptcha-response=' + captchaToken,
                    dataType: 'json',
                    success: function(data) {
                        if(data.status) {
                            notyf.success(data.message || 'Contraseña actualizada correctamente');
                            setTimeout(() => {
                                window.location.href = '<?= $config['site']['url']; ?>';
                            }, 2000);
                        } else {
                            notyf.error(data.message || 'Error al actualizar');
                            btn.prop('disabled', false).text('Actualizar Contraseña');
                        }
                    },
                    error: function() {
                        notyf.error('Error de conexión con el servidor');
                        btn.prop('disabled', false).text('Actualizar Contraseña');
                    }
                });
            };

            // Lógica condicional: ¿Hay Captcha configurado?
            <?php if (!empty($config['google']['captcha']['public'])): ?>
                grecaptcha.ready(function() {
                    grecaptcha.execute('<?php echo $config['google']['captcha']['public']; ?>', {action: 'change_password'}).then(function(token) {
                        sendForm(token);
                    });
                });
            <?php else: ?>
                // Si no hay captcha, enviamos directamente
                sendForm();
            <?php endif; ?>
        });
    });
</script>

</body>
</html>