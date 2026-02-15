<?php

    function user($id, $columna = null) {
        global $conn;

        if (empty($id)) return null;

        $user_id = mysqli_real_escape_string($conn, $id);

        $query = "SELECT * FROM users WHERE id = '$user_id' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $userData = mysqli_fetch_assoc($result);

            if ($columna !== null) {
                return isset($userData[$columna]) ? $userData[$columna] : 'Columna no encontrada';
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