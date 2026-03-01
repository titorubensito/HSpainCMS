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
    <title>Restablecer Contraseña - <?php echo $config['site']['name']; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <script src="https://www.google.com/recaptcha/api.js?render=<?php echo $config['google']['captcha']['public']; ?>"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="<?= $config['cdn']; ?>/js/reset-password.js"></script>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; display: flex; justify-content: center; padding-top: 50px; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { margin-top: 0; color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #666; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:disabled { background: #ccc; }
        .error-msg { color: #ef4444; text-align: center; }
    </style>
</head>
<body>
    <script>
        const notyf = new Notyf({ duration: 4000, position: { x: 'right', y: 'top' } });
        const publicSiteKey = "<?php echo $config['google']['captcha']['public'] ?? ''; ?>";
    </script>

<div class="container">
    <?php if ($isValidToken): ?>
        <h2>Nueva Contraseña</h2>
        <p style="font-size: 14px; color: #777;">Introduce tu nueva clave de acceso.</p>
        
        <form id="formChangePassword" action="<?= $config['api']; ?>/auth/change-password">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
            
            <div class="form-group">
                <label>Nueva Contraseña</label>
                <input type="password" name="password" required placeholder="mínimo 6 caracteres">
            </div>

            <div class="form-group">
                <label>Confirmar Contraseña</label>
                <input type="password" name="confirm_password" required placeholder="repite la contraseña">
            </div>

            <button type="submit" id="btnSubmit">Actualizar Contraseña</button>
        </form>
    <?php else: ?>
        <div class="error-msg">
            <h2>Enlace Inválido</h2>
            <p>El token de recuperación ha expirado, es incorrecto o ya fue utilizado.</p>
            <a href="<?= $config['site']['url']; ?>">Volver al login</a>
        </div>
    <?php endif; ?>
</div>



<?php if (!empty($config['google']['captcha']['public'])): ?>
<?php endif; ?>



</body>
</html>