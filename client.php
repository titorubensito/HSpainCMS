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

    $ticket = user($_SESSION['id'], 'auth_ticket');
    $delay = (empty($ticket) || strlen($ticket) < 5) ? 10000 : 120000; 

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <link rel="icon" href="<?= $config['cdn']; ?>/cliente/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $config['cdn']; ?>/cliente/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $config['cdn']; ?>/cliente/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $config['cdn']; ?>/cliente/favicon-16x16.png">
    <link rel="manifest" crossorigin="use-credentials" href="<?= $config['cdn']; ?>/cliente/site.webmanifest">
    <link rel="mask-icon" href="<?= $config['cdn']; ?>/cliente/safari-pinned-tab.svg" color="#000000">
    <meta name="apple-mobile-web-app-title" content="Nitro">
    <meta name="application-name" content="Nitro">
    <meta name="msapplication-TileColor" content="#000000">
    <meta name="theme-color" content="#000000" />
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title><?= $config['site']['name']; ?> - Jugando como <?= user($_SESSION['id'], 'username'); ?></title>
    <script type="module" crossorigin src="<?= $config['cdn']; ?>/cliente/assets/index-b4930ab0.js"></script>
    <link rel="modulepreload" crossorigin href="<?= $config['cdn']; ?>/cliente/assets/vendor-48792d42.js">
    <link rel="modulepreload" crossorigin href="<?= $config['cdn']; ?>/cliente/assets/nitro-renderer-493a6bde.js">
    <link rel="stylesheet" href="<?= $config['cdn']; ?>/cliente/src/assets/index.css?c=<?= time(); ?>">
  </head>
<body>

    <div id="root" class="w-100 h-100"></div>
    <script>
      const NitroConfig = {
        "config.urls": [ '<?= $config['cdn']; ?>/cliente/renderer-config.json?c=<?= time(); ?>', '<?= $config['cdn']; ?>/cliente/ui-config.json?c=<?= time(); ?>' ],
        "external.texts.url": "<?= $config['site']['swf']; ?>/gamedata/json/ExternalTexts.json?c=<?= time(); ?>",
        "thumbnails.url": "<?= $config['site']['swf']; ?>/c_images/camera/thumbnail/%thumbnail%.png?c=<?= time(); ?>",
        "sso.ticket": (new URLSearchParams(window.location.search).get('sso') || null),
        "sso.ticket": "<?= $ticket; ?>",
        "forward.type": (new URLSearchParams(window.location.search).get('room') ? 2 : -1),
        "forward.id": (new URLSearchParams(window.location.search).get('room') || 0),
        "friend.id": (new URLSearchParams(window.location.search).get('friend') || 0),
      };
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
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
