<?php

    header('Content-Type: application/json');
    require dirname(__DIR__, 2) . '/inc/core.php';

    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $token_captcha = $_POST['g-recaptcha-response'] ?? '';
    $user_ip = $_SERVER['REMOTE_ADDR'];

    if (empty($email)) {
        msg(false, 'Por favor, introduce tu correo electrónico.');
    }

    $ch = curl_init("https://www.google.com/recaptcha/api/siteverify");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, [
        'secret' => $config['google']['captcha']['secret'],
        'response' => $token_captcha,
        'remoteip' => $user_ip
    ]);
    $captcha_res = json_decode(curl_exec($ch), true);
    if (!$captcha_res['success'] || $captcha_res['score'] < 0.5) {
        msg(false, 'Actividad sospechosa detectada (reCAPTCHA).');
    }

    try {
        $stmt = $conn->prepare("SELECT id, username, mail FROM users WHERE mail = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        $response_msg = 'Si tu correo existe en nuestra base de datos, recibirás un enlace de recuperación en breve.';

        if ($user) {
            $recovery_token = bin2hex(random_bytes(32));
            $expires = time() + 3600;

            $conn->prepare("UPDATE users_password_resets SET used = '1' WHERE user_id = ?")->execute([$user['id']]);

            $ins = $conn->prepare("INSERT INTO users_password_resets (user_id, token, expires_at, ip_address) VALUES (?, ?, ?, ?)");
            $ins->execute([$user['id'], $recovery_token, $expires, $user_ip]);

            $reset_link = $config['site']['url'] . "/user/new-password/" . $recovery_token;
            
            $htmlContent = '
            <div style="background-color: #0a0a0a; color: #ffffff; padding: 40px; font-family: sans-serif; border-radius: 15px;">
                <img src="https://i.imgur.com/Gy9Bekc.png" style="width: 150px; margin-bottom: 20px;">
                <h1 style="font-size: 24px; color: #3b82f6;">Restablecer tu contraseña</h1>
                <p>Hola <strong>'.$user['username'].'</strong>,</p>
                <p>Has solicitado restablecer tu contraseña en '.$config['site']['name'].'. Haz clic en el siguiente botón para continuar:</p>
                <div style="text-align: center; margin: 30px 0;">
                    <a href="'.$reset_link.'" style="background-color: #3b82f6; color: white; padding: 12px 25px; text-decoration: none; border-radius: 8px; font-weight: bold;">CAMBIAR CONTRASEÑA</a>
                </div>
                <p style="font-size: 12px; color: #666;">Este enlace expirará en 60 minutos. Si no solicitaste este cambio, puedes ignorar este correo.</p>
                <hr style="border: 0; border-top: 1px solid #333; margin: 20px 0;">
                <p style="font-size: 11px; color: #444;">&copy; '.date('Y').' '.$config['site']['name'].' Staff Team.</p>
            </div>';

            // Enviar con Resend
            $resend = Resend::client($config['email']['api']); 
            $resend->emails->send([
                'from' => $config['site']['name'] . ' <' . $config['email']['noreply'] . '>',
                'to' => [$email],
                'subject' => 'Recuperación de cuenta - ' . $config['site']['name'],
                'html' => $htmlContent
            ]);
        }

        echo json_encode(['status' => 'success', 'message' => $response_msg]);

    } catch (Exception $e) {
        error_log("Reset Error: " . $e->getMessage());
        msg(false, 'Error al procesar la solicitud.');
    }

?>