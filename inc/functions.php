<?php

    function user($id, $columna = null) {
        global $conn;
        if (empty($id)) return null;

        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $userData = $stmt->fetch();

        if ($userData) {
            if ($columna !== null) {
                return $userData[$columna] ?? 'Columna no encontrada';
            }
            return $userData;
        }
        return null;
    }

    function balance($id, $currency = 'credits') {
        global $conn;
        if (empty($id)) return 0;

        switch ($currency) {
            case 'credits':
                $stmt = $conn->prepare("SELECT credits FROM users WHERE id = ? LIMIT 1");
                $stmt->execute([$id]);
                return $stmt->fetchColumn() ?: 0;

            case 'duckets':
                $stmt = $conn->prepare("SELECT amount FROM users_currency WHERE user_id = ? AND type = 0 LIMIT 1");
                $stmt->execute([$id]);
                return $stmt->fetchColumn() ?: 0;

            case 'diamonds':
                $stmt = $conn->prepare("SELECT amount FROM users_currency WHERE user_id = ? AND type = 5 LIMIT 1");
                $stmt->execute([$id]);
                return $stmt->fetchColumn() ?: 0;

            default:
                return 0;
        }
    }

    function generateUserJson($userId) {
        global $conn, $config;

        $u = user($userId);
        if (!$u) return false;

        $userData = [
            'info' => [
                'username' => $u['username'],
                'look'     => $u['look'],
                'motto'    => $u['motto']
            ],
            'balance' => [
                'credits'  => balance($userId, 'credits'),
                'duckets'  => balance($userId, 'duckets'),
                'diamonds' => balance($userId, 'diamonds')
            ],
            'friends' => $conn->query("SELECT u.username, u.look, u.online FROM messenger_friendships f JOIN users u ON f.user_two_id = u.id WHERE f.user_one_id = $userId ORDER BY u.online DESC LIMIT 15")->fetchAll(PDO::FETCH_ASSOC),
            'badges' => $conn->query("SELECT badge_code, slot_id FROM users_badges WHERE user_id = $userId ORDER BY slot_id DESC LIMIT 12")->fetchAll(PDO::FETCH_ASSOC),
            'last_update' => time()
        ];

        $userJsonPath = JSON_PATH . 'users/';
        if (!is_dir($userJsonPath)) mkdir($userJsonPath, 0777, true);
        
        $filePath = $userJsonPath . "me-{$userId}.json";
        file_put_contents($filePath, json_encode($userData, JSON_UNESCAPED_UNICODE));

        return $userData;
    }

    function userSession($required = true) {
        global $config;

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $is_logged = isset($_SESSION['id']);

        if ($required && !$is_logged) {
            header("Location: " . $config['site']['url']);
            exit();
        }
    }

    function msg($status = true, $message = null, $redirect = null) {
        $response = [
            'status'  => $status, // true o false
            'message' => $message
        ];

        if ($redirect !== null) {
            $response['redirect_url'] = $redirect;
        }

        echo json_encode($response);
        exit;
    }

    function haceTiempo($timestamp) {
        $diferencia = time() - $timestamp;

        if ($diferencia < 1) { return 'justo ahora'; }

        $intervalos = [
            31536000 => 'año',
            2592000  => 'mes',
            604800   => 'se',
            86400    => 'día',
            3600     => 'hora',
            60       => 'minuto',
            1        => 'segundo'
        ];

        foreach ($intervalos as $segundos => $nombre) {
            $cantidad = floor($diferencia / $segundos);
            
            if ($cantidad >= 1) {
                $plural = ($cantidad > 1) ? ($nombre === 'mes' ? 'es' : 's') : '';
                return 'Hace ' . $cantidad . ' ' . $nombre . $plural;
            }
        }
    }

    function getRelativeTime($ts) {
        if ($ts <= 0) return "Nunca";
        $diff = time() - $ts;
        if ($diff < 1) return 'ahora mismo';
        $intervals = [
            31536000 => 'año', 2592000 => 'mes', 604800 => 'sem',
            86400 => 'día', 3600 => 'h', 60 => 'min', 1 => 'seg'
        ];
        foreach ($intervals as $sec => $str) {
            $d = $diff / $sec;
            if ($d >= 1) {
                $r = round($d);
                $unit = ($r > 1) ? ($str == 'mes' ? 'meses' : $str . 's') : $str;
                return 'hace ' . $r . ' ' . $unit;
            }
        }
    }

    function generateSSO($userId, $length = 32) {
        global $conn, $config;
        if (empty($userId)) return null;

        $prefix = "HSpain";
        $version = $config['site']['version'];
        
        $randomPart = bin2hex(random_bytes($length / 2));
        $sso = sprintf('%s-%s-%s-SSO', $prefix, $version, $randomPart);

        // ACTUALIZAR BASE DE DATOS PARA EL EMULADOR
        $stmt = $conn->prepare("UPDATE users SET auth_ticket = ? WHERE id = ?");
        $stmt->execute([$sso, $userId]);

        return $sso;
    }

    function cms_log($action, $data = null) {
        global $conn;

        $user_id    = $_SESSION['id'] ?? null;
        $ip         = $_SERVER['REMOTE_ADDR'];
        $timestamp  = time();
        
        if ($data === null) {
            $data = $_POST;
        }

        if (is_array($data)) {
            $sensitive_fields = ['password', 'confirm_password', 'old_password', 'new_password'];
            foreach ($sensitive_fields as $field) {
                if (isset($data[$field])) {
                    $data[$field] = '********';
                }
            }
            $data = json_encode($data, JSON_UNESCAPED_UNICODE);
        }

        $machine_id = $_POST['machine_id'] ?? ($_POST['birthday'] ?? 'unknown');

        try {
            $stmt = $conn->prepare("INSERT INTO cms_logs (user_id, action, ip, machine_id, data, timestamp) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $action, $ip, $machine_id, $data, $timestamp]);
        } catch (Exception $e) {
            error_log("Error en cms_log: " . $e->getMessage());
        }
    }

    function checkFastLimit($maxRequests = 10, $blockSeconds = 60) {
        return true; // DESACTIVADO PARA QUE NITRO CARGUE BIEN LOS ASSETS
    $ip = $_SERVER['REMOTE_ADDR'];
    $hash = md5($ip);
    $file = sys_get_temp_dir() . '/rate_' . $hash; // Archivo en /tmp (muy rápido)

    $now = time();

    if (file_exists($file)) {
        $data = json_decode(file_get_contents($file), true);

        // Si ya está bloqueado, ni siquiera procesamos el resto
        if (isset($data['blocked_until']) && $now < $data['blocked_until']) {
            header('HTTP/1.1 429 Too Many Requests');
            die("IP Bloqueada por seguridad. Inténtalo en un rato.");
        }

        // Si es el mismo segundo, sumamos
        if ($data['last_time'] == $now) {
            $data['count']++;
        } else {
            $data['count'] = 1;
            $data['last_time'] = $now;
        }

        // Si se pasa de 10 peticiones/seg, creamos bloqueo de archivo
        if ($data['count'] > $maxRequests) {
            $data['blocked_until'] = $now + $blockSeconds;
            file_put_contents($file, json_encode($data));
            header('HTTP/1.1 429 Too Many Requests');
            die("Flood detectado. Tu IP ha sido restringida.");
        }
    } else {
        $data = ['last_time' => $now, 'count' => 1];
    }

    file_put_contents($file, json_encode($data));
}

?>