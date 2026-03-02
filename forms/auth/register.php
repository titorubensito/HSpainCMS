<?php

    header('Content-Type: application/json');
    require dirname(__DIR__, 2) . '/inc/core.php';

    $username         = trim($_POST['username'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $token            = $_POST['g-recaptcha-response'] ?? '';
    $machine_id       = $_POST['birthday'] ?? 'unknown'; // Se pone 'birthday' para confundir al usuario que inspeccione la web jeje
    $referrer_name    = trim($_GET['ref'] ?? '');
    $user_ip          = $_SERVER['REMOTE_ADDR'];
    $time             = time();

    if (($config['modules']['register'] ?? true) === false) {
        msg(false, 'El registro está deshabilitado actualmente.');
    }

    if (empty($username) || empty($email) || empty($password)) {
        msg(false, 'Todos los campos son obligatorios.');
    }

    if ($password !== $confirm_password) {
        msg(false, 'Las contraseñas no coinciden.');
    }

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

    try {
        $ban_check = $conn->prepare("
            SELECT ban_reason, ban_expire 
            FROM bans 
            WHERE (ip = ? OR machine_id = ?) 
            AND (ban_expire > UNIX_TIMESTAMP() OR ban_expire = 0) 
            AND type IN ('ip', 'machine', 'super')
            LIMIT 1
        ");
        $ban_check->execute([$user_ip, $machine_id]);
        $ban = $ban_check->fetch();

        if ($ban) {
            $expire = ($ban['ban_expire'] == 0) ? 'Permanente' : date('d/m/Y', $ban['ban_expire']);
            msg(false, "Acceso denegado. Motivo: {$ban['ban_reason']}. Expira: {$expire}");
        }

        $check_dup = $conn->prepare("SELECT id FROM users WHERE username = ? OR mail = ? LIMIT 1");
        $check_dup->execute([$username, $email]);
        if ($check_dup->rowCount() > 0) {
            msg(false, 'El nombre de usuario o el email ya están en uso.');
        }

        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $defaults        = $config['user_defaults'];
        $current_sso     = generateSSO();

        $sql = "INSERT INTO users (
                    username, password, mail, real_name, auth_ticket,
                    account_created, last_login, last_online,
                    motto, look, gender, rank, 
                    credits, pixels, points,
                    ip_register, ip_current, machine_id, home_room
                ) VALUES (
                    ?, ?, ?, ?, ?,
                    ?, ?, ?, 
                    ?, ?, ?, ?, 
                    ?, ?, ?, 
                    ?, ?, ?, ?
                )";

        $stmt = $conn->prepare($sql);
        
        $success = $stmt->execute([
            $username, 
            $hashed_password, 
            $email,
            $defaults['real_name'],
            $current_sso,
            $time,                 
            $time,                 
            $time,                 
            $defaults['motto'],
            $defaults['look'],
            $defaults['gender'],
            $defaults['rank'],
            $defaults['credits'],
            $defaults['pixels'],
            $defaults['points'],
            $user_ip,              
            $user_ip,              
            $machine_id,           
            $defaults['home_room']
        ]);

        if ($success) {
            $new_id = $conn->lastInsertId();

            if (!empty($referrer_name)) {
                $check_ref = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
                $check_ref->execute([$referrer_name]);
                $ref_user = $check_ref->fetch();

                if ($ref_user && $ref_user['id'] != $new_id) {
                    
                    $ins_ref = $conn->prepare("
                        INSERT INTO users_referrals (user_id, referrer_id, timestamp, ip, machine_id, reward_given) 
                        VALUES (?, ?, ?, ?, ?, '1')
                    ");
                    $ins_ref->execute([$new_id, $ref_user['id'], $time, $user_ip, $machine_id]);

                    $reward = $conn->prepare("UPDATE users SET credits = credits + 1000 WHERE id = ?");
                    $reward->execute([$ref_user['id']]);
                }
            }
            
            session_regenerate_id(true);
            $_SESSION['id'] = $new_id;
            $_SESSION['sso'] = $current_sso;
            cms_log('user_register');
            msg(true, "¡Bienvenido, {$username}! Tu cuenta ha sido creada.", $config['site']['url'] . '/me');
        }

    } catch (PDOException $e) {
        error_log("Register Error: " . $e->getMessage());
        msg(false, 'Error en el servidor. Inténtalo de nuevo.');
    }

?>