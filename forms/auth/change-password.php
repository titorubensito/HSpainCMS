<?php

    header('Content-Type: application/json');
    require dirname(__DIR__, 2) . '/inc/core.php';

    if (($config['modules']['reset-password'] ?? true) === false) {
        msg(false, 'La recuperación de cuenta está deshabilitada actualmente.');
    }

    $token    = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $captcha_token = $_POST['g-recaptcha-response'] ?? '';
    $user_ip  = $_SERVER['REMOTE_ADDR'];

    if (empty($token) || empty($password)) msg(false, 'Faltan datos obligatorios.');
    if (strlen($password) < 6) msg(false, 'La contraseña debe tener al menos 6 caracteres.');
    if ($password !== $confirm) msg(false, 'Las contraseñas no coinciden.');

    $captcha_secret = $config['google']['captcha']['secret'] ?? null;
    if (!empty($captcha_secret)) {
        $ch = curl_init("https://www.google.com/recaptcha/api/siteverify");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'secret'   => $captcha_secret,
            'response' => $captcha_token
        ]);
        $captcha_res = json_decode(curl_exec($ch));
        if (!$captcha_res || !$captcha_res->success || ($captcha_res->score ?? 0) < 0.5) {
            msg(false, 'Error de validación de seguridad (Captcha).');
        }
    }

    try {
        $stmt = $conn->prepare("
            SELECT id, user_id, expires_at 
            FROM users_password_resets 
            WHERE token = ? AND used = '0' 
            LIMIT 1
        ");
        $stmt->execute([$token]);
        $resetData = $stmt->fetch();

        if (!$resetData) {
            msg(false, 'El enlace es inválido o ya ha sido usado.');
        }

        if (time() > $resetData['expires_at']) {
            msg(false, 'Este enlace ha expirado. Solicita uno nuevo.');
        }

        $conn->beginTransaction();

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        $updateUser = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $updateUser->execute([$hashedPassword, $resetData['user_id']]);

        $burnToken = $conn->prepare("UPDATE users_password_resets SET used = '1' WHERE id = ?");
        $burnToken->execute([$resetData['id']]);

        $conn->commit();
        cms_log('user_reset_change_password');
        msg(true, '¡Contraseña cambiada!', $config['site']['url']);

    } catch (PDOException $e) {
        if ($conn->inTransaction()) $conn->rollBack();
        msg(false, 'Error crítico en el servidor.');
    }

?>