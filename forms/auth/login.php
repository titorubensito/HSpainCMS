<?php

    header('Content-Type: application/json');
    require dirname(__DIR__, 2) . '/inc/core.php';

    $username   = trim($_POST['username'] ?? '');
    $password   = $_POST['password'] ?? '';
    $token      = $_POST['g-recaptcha-response'] ?? '';
    $machine_id = $_POST['machine_id'] ?? 'unknown'; 
    $user_ip    = $_SERVER['REMOTE_ADDR'];

    $login_enabled       = $config['modules']['login'] ?? true;
    $staff_login_enabled = $config['modules']['login_staff'] ?? false;

    if (!$login_enabled && !$staff_login_enabled) {
        msg(false, 'El inicio de sesión está totalmente deshabilitado.');
    }

    if (empty($username) || empty($password)) msg(false, 'Campos obligatorios vacíos');

    /* CAPTCHA DESACTIVADO PARA DESARROLLO EN LOCAL */
    /*
    $captcha_secret = $config['google']['captcha']['secret'] ?? null;
    if (!empty($captcha_secret)) {
        $ch = curl_init("https://www.google.com/recaptcha/api/siteverify");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'secret'   => $captcha_secret,
            'response' => $token
        ]);
        $captcha_res = json_decode(curl_exec($ch));
        if (!$captcha_res || !$captcha_res->success || ($captcha_res->score ?? 0) < 0.5) {
            msg(false, 'Error de seguridad reCAPTCHA.');
        }
    }
    */

    try {
        $stmt = $conn->prepare("SELECT id, username, password, rank, machine_id FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            
            if (!$login_enabled && $staff_login_enabled) {
                if ($user['rank'] <= 1) {
                    msg(false, 'El acceso está restringido solo a miembros del Staff.');
                }
            }

            $ban_check = $conn->prepare("
                SELECT ban_reason, ban_expire 
                FROM bans 
                WHERE (user_id = ? OR ip = ? OR machine_id = ?) 
                AND (ban_expire > UNIX_TIMESTAMP() OR ban_expire = 0) 
                ORDER BY id DESC LIMIT 1
            ");
            $ban_check->execute([$user['id'], $user_ip, $machine_id]);
            $ban = $ban_check->fetch();

            if ($ban) {
                $expire = ($ban['ban_expire'] == 0) ? 'Permanente' : date('d/m/Y H:i', $ban['ban_expire']);
                msg(false, "Cuenta suspendida.<br>Expira: {$expire}");
            }

            $update = $conn->prepare("UPDATE users SET ip_current = ?, machine_id = ? WHERE id = ?");
            $update->execute([$user_ip, $machine_id, $user['id']]);

            session_regenerate_id(true);
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            cms_log('user_login');
            msg(true, "¡Bienvenido!", $config['site']['url'] . '/me');

        } else {
            msg(false, 'Usuario o contraseña incorrectos');
        }

    } catch (PDOException $e) {
        error_log($e->getMessage());
        msg(false, 'Error crítico de base de datos.');
    }
    
?>