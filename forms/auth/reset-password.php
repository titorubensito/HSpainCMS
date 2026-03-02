<?php

    header('Content-Type: application/json');
    require dirname(__DIR__, 2) . '/inc/core.php';

    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $token_captcha = $_POST['g-recaptcha-response'] ?? '';
    $user_ip = $_SERVER['REMOTE_ADDR'];

    if (empty($email)) {
        msg(false, 'Por favor, introduce tu correo electrónico.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) msg(false, 'Email inválido');

    if ($config['modules']['reset-password'] !== true) {
        msg(false, 'La recuperación de contraseñas no está disponible en este momento.');
    }

    if (!empty($config['google']['captcha']['public']) && !empty($config['google']['captcha']['secret'])) {
        $ch = curl_init("https://www.google.com/recaptcha/api/siteverify");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'secret' => $config['google']['captcha']['secret'],
            'response' => $token_captcha,
            'remoteip' => $user_ip
        ]);
        $captcha_res = json_decode(curl_exec($ch), true);
        if (!$captcha_res['success'] || $captcha_res['score'] < 0.5) {
            msg(false, 'Actividad sospechosa detectada.');
        }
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

            $reset_link = $config['site']['url'] . "/user/reset/" . $recovery_token;
            
            $htmlContent = '
            <table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt">
                <tbody>
                    <tr>
                        <td class="v1container" style="color: #000000; font-family: \'Ubuntu\', \'Trebuchet MS\', \'Lucida Grande\', \'Lucida Sans Unicode\', \'Lucida Sans\', Tahoma, sans-serif; border-collapse: collapse; padding: 0 10px 0 10px">
                            
                            <table align="center" border="0" cellpadding="0" cellspacing="0" class="v1full" style="border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%">
                                <tbody>
                                    <tr>
                                        <td align="left" class="v1header" style="color: #000000; font-family: \'Ubuntu\', \'Trebuchet MS\', \'Lucida Grande\', \'Lucida Sans Unicode\', \'Lucida Sans\', Tahoma, sans-serif; border-collapse: collapse; padding: 10px 0 0 0">
                                            <img src="' . $config['site']['logo'] . '" alt="'. $config['site']['name'] .'" style="width:200px;height:auto;-ms-interpolation-mode: bicubic; image-rendering: pixelated">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <table align="center" border="0" cellpadding="0" cellspacing="0" class="v1full" style="border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%">
                                <tbody>
                                    <tr>
                                        <td align="left" class="v1content" style="color: #000000; font-family: \'Ubuntu\', \'Trebuchet MS\', \'Lucida Grande\', \'Lucida Sans Unicode\', \'Lucida Sans\', Tahoma, sans-serif; border-collapse: collapse; padding: 32px 0 24px 0">
                                            <h1 style="font-family: \'Ubuntu Condensed\', \'Trebuchet MS\', \'Lucida Grande\', \'Lucida Sans Unicode\', \'Lucida Sans\', Tahoma, sans-serif; font-size: 24px; font-weight: normal; line-height: 1; margin: 0; padding: 0 0 24px 0">¡Hola ' . $user['username'] . '!</h1>
                                            <p style="color: #000000; font-family: \'Ubuntu\', \'Trebuchet MS\', \'Lucida Grande\', \'Lucida Sans Unicode\', \'Lucida Sans\', Tahoma, sans-serif; font-size: 16px; line-height: 1.4; padding: 0; margin: 0 0 16px 0">Recibimos una solicitud para restablecer la contraseña de tu cuenta en <strong>' . $config['site']['name'] . '</strong>.</p>
                                            <p style="color: #000000; font-family: \'Ubuntu\', \'Trebuchet MS\', \'Lucida Grande\', \'Lucida Sans Unicode\', \'Lucida Sans\', Tahoma, sans-serif; font-size: 16px; line-height: 1.4; margin: 16px 0 16px 0; padding: 0">Para elegir una nueva contraseña, simplemente haz clic en el botón de abajo. Este enlace caducará en 60 minutos.</p>
                                            
                                            <p style="margin: 30px 0; text-align: center;">
                                                <a href="' . $reset_link . '" style="text-decoration: none; color: #ffffff; background-color: #3b82f6; border-radius: 5px; display: inline-block; font-family: \'Ubuntu Condensed\', \'Trebuchet MS\', \'Lucida Grande\', \'Lucida Sans Unicode\', \'Lucida Sans\', Tahoma, sans-serif; font-size: 18px; font-weight: bold; padding: 12px 32px;" target="_blank">RESTABLECER CONTRASEÑA</a>
                                            </p>

                                            <p style="color: #666666; font-family: \'Ubuntu\', \'Trebuchet MS\', \'Lucida Grande\', \'Lucida Sans Unicode\', \'Lucida Sans\', Tahoma, sans-serif; font-size: 13px; line-height: 1.4; margin: 16px 0 16px 0; padding: 0">Si tú no has solicitado este cambio, puedes ignorar este correo de forma segura; tu contraseña actual seguirá funcionando.</p>
                                            
                                            <p style="color: #000000; font-family: \'Ubuntu\', \'Trebuchet MS\', \'Lucida Grande\', \'Lucida Sans Unicode\', \'Lucida Sans\', Tahoma, sans-serif; font-size: 16px; line-height: 1.4; padding: 0; margin: 16px 0 0 0">Hasta pronto,<br>– El equipo de Staff de ' . $config['site']['name'] . '</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <table align="center" border="0" cellpadding="0" cellspacing="0" class="v1full" style="border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%">
                                <tbody>
                                    <tr>
                                        <td align="center" class="v1footer" style="font-family: \'Ubuntu\', \'Trebuchet MS\', \'Lucida Grande\', \'Lucida Sans Unicode\', \'Lucida Sans\', Tahoma, sans-serif; border-collapse: collapse; color: #818a91; border-top: 1px solid #aaaaaa; font-size: 10px; line-height: 1.4; padding: 10px">
                                            &copy; '. date('Y') .' ' . $config['site']['name'] . '. Todos los derechos reservados.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </td>
                    </tr>
                </tbody>
            </table>
            ';

            // Enviar con Resend
            $resend = Resend::client($config['email']['api']); 
            $resend->emails->send([
                'from' => $config['site']['name'] . ' <' . $config['email']['noreply'] . '>',
                'to' => [$email],
                'subject' => 'Recuperación de cuenta - ' . $config['site']['name'],
                'html' => $htmlContent
            ]);
        }
        cms_log('user_reset_password');
        echo json_encode(['status' => 'success', 'message' => $response_msg]);

    } catch (Exception $e) {
        error_log("Reset Error: " . $e->getMessage());
        msg(false, 'Error al procesar la solicitud.');
    }

?>