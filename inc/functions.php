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

?>