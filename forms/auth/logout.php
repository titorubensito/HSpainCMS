<?php

    header('Content-Type: application/json');
    require dirname(__DIR__, 2) . '/inc/core.php';

    if(isset($_SESSION['id'])){

        session_unset();
        session_destroy();

    }

    header("Location: " . $config['site']['url']);

?>
