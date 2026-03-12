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
            604800   => 'semana',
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

    function generateSSO($length = 32) {
        global $config;
        $prefix = "CodetechES";
        $version = $config['site']['version'];
        
        $randomPart = bin2hex(random_bytes($length / 2));
        return sprintf('%s-%s-%s-SSO', $prefix, $version, $randomPart);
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

?>