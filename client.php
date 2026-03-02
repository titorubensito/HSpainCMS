<?php

    require_once __DIR__ . '/inc/core.php';
    if(!isset($_SESSION['id'])){
        header("Location: " . $config['site']['url']);
        exit;
    }

    $ssonow = GenerateSSO();

    $params = [
        'sso' => $_SERVER['REMOTE_ADDR'] ? 'null' : $ssonow,
        'room' => isset($_GET['room']) ? $_GET['room'] : null,
        'friend' => isset($_GET['friend']) ? $_GET['friend'] : null,
    ];
    $queryParams = http_build_query(array_filter($params));

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $config['site']['name']; ?> - Jugando como <?= user($_SESSION['id'], 'username'); ?></title>
</head>
<body>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            <?php 
                $ticket = user($_SESSION['id'], 'auth_ticket');
                $delay = (empty($ticket) || strlen($ticket) < 5) ? 10000 : 120000; 
            ?>

            setTimeout(() => {
                fetch('<?= $config['api']; ?>/auth/sso')
                    .then(r => r.json())
                    .then(d => {
                        if (d.status) {
                            console.log('SSO OK');
                        }
                    })
                    .catch(e => console.error('API Error'));
            }, <?= $delay; ?>);
        });
    </script>
    
</body>
</html>