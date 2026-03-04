<?php

    require_once __DIR__ . '/inc/core.php';
    if(!isset($_SESSION['id'])){
        header("Location: " . $config['site']['url']);
        exit;
    }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $config['site']['name']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #060b13;
            --hsp-blue: #3b82f6;
            --hsp-green: #2ecc71;
            --hsp-green-dark: #27ae60;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        .main-container {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 40px;
        }

        .hsp-logo {
            font-size: clamp(100px, 15vw, 160px);
            font-weight: 800;
            font-style: italic;
            color: #ffffff;
            margin: 0;
            padding: 0;
            letter-spacing: -6px;
            position: relative;
            user-select: none;
            animation: hspNeon 4s ease-in-out infinite, hspFloat 5s ease-in-out infinite;
        }

        @keyframes hspNeon {
            0%, 100% {
                text-shadow: 0 0 10px rgba(255, 255, 255, 0.8), 0 0 25px var(--hsp-blue), 0 0 45px var(--hsp-blue);
            }
            50% {
                text-shadow: 0 0 5px rgba(255, 255, 255, 0.4), 0 0 15px var(--hsp-blue), 0 0 25px rgba(59, 130, 246, 0.4);
            }
        }

        @keyframes hspFloat {
            0%, 100% { transform: translateY(0px) rotate(-1deg); }
            50% { transform: translateY(-15px) rotate(1deg); }
        }

        .btn-jugar {
            text-decoration: none;
            background-color: var(--hsp-green);
            color: #ffffff;
            border: none;
            padding: 22px 70px;
            font-size: 26px;
            font-weight: 800;
            text-transform: uppercase;
            border-radius: 18px;
            cursor: pointer;
            box-shadow: 0 6px 0 var(--hsp-green-dark), 0 15px 30px rgba(0, 0, 0, 0.4);
            transition: all 0.1s ease;
            letter-spacing: 1px;
        }

        .btn-jugar:hover {
            filter: brightness(1.1);
            box-shadow: 0 6px 0 var(--hsp-green-dark), 0 0 25px rgba(46, 204, 113, 0.4);
        }

        .btn-jugar:active {
            transform: translateY(4px);
            box-shadow: 0 2px 0 var(--hsp-green-dark), 0 5px 10px rgba(0, 0, 0, 0.3);
        }

        .logout-link {
            color: rgba(255, 255, 255, 0.25);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            text-transform: lowercase;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .logout-link:hover {
            color: #f87171;
            opacity: 1;
        }
    </style>
</head>
<body>

    <div class="main-container">
        <h1 class="hsp-logo">HSP</h1>
        
        <a href="<?= $config['site']['url']; ?>/client" class="btn-jugar">JUGAR AHORA</a>
        
        <a href="<?= $config['site']['url']; ?>/user/logout" class="logout-link">Cerrar sesión</a>
    </div>

</body>
</html>