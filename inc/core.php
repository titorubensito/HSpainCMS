<?php

    require dirname(__DIR__) . '/vendor/autoload.php';

    // session_start([
    //     'cookie_lifetime' => 86400,
    //     'cookie_secure' => false, // Solo si se usa HTTPS
    //     'cookie_httponly' => true, // Evita acceso desde JS
    //     'cookie_samesite' => 'Lax'
    // ]);
    session_start();

    require_once 'config.php';

    require_once 'json.php';

    require_once 'database.php';

    require_once 'functions.php';

    require_once 'maintenance.php';

    checkFastLimit($config['site']['rate_limit'][0], $config['site']['rate_limit'][1]); // peticiones, segundos

    

?>