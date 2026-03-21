<?php

    if(isset($_SESSION['id'])){
        if(user($_SESSION['id'], 'rank') <= 1){
            if ($config['modules']['maintenance']) {
                if (!(basename($_SERVER['PHP_SELF']) === 'mantenimiento.php' || strpos($_SERVER['REQUEST_URI'], '/auth/') !== false || strpos($_SERVER['REQUEST_URI'], '/api/') !== false)) {
                    header("Location: " . $config['site']['url'] . "/mantenimiento");
                    exit();
                }
            } else {
                if (basename($_SERVER['PHP_SELF']) === 'mantenimiento.php') {
                    header("Location: " . $config['site']['url'] . "/me");
                    exit();
                }
            }
        }
    } else {
        if ($config['modules']['maintenance']) {
            if (!(basename($_SERVER['PHP_SELF']) === 'mantenimiento.php' || strpos($_SERVER['REQUEST_URI'], '/auth/') !== false || strpos($_SERVER['REQUEST_URI'], '/api/') !== false)) {
                header("Location: " . $config['site']['url'] . "/mantenimiento");
                exit();
            }
        } else {
            if (basename($_SERVER['PHP_SELF']) === 'mantenimiento.php') {
                header("Location: " . $config['site']['url'] . "/me");
                exit();
            }
        }
    }

?>