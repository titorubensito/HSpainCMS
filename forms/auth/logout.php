<?php

    header('Content-Type: application/json');
    require dirname(__DIR__, 2) . '/inc/core.php';

    if(isset($_SESSION['id'])){

        cms_log('user_logout');
        session_unset();
        session_destroy();

    }

    header("Location: " . $config['site']['url']);

?>
