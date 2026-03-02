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