<?php require_once __DIR__ . '/inc/core.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $_SERVER['REQUEST_URI']; ?> - Página no encontrada</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #334155;
        }

        .container {
            text-align: center;
            padding: 2rem;
        }

        .error-code {
            font-size: 120px;
            font-weight: 900;
            line-height: 1;
            color: #007bff;
            margin-bottom: 10px;
            text-shadow: 4px 4px 0px #dbeafe;
        }

        .error-message {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #1e293b;
        }

        .description {
            font-size: 16px;
            color: #64748b;
            margin-bottom: 30px;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-home {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 12px 32px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 123, 255, 0.2);
        }

        .btn-home:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 123, 255, 0.3);
        }

        /* Pequeña animación para el 404 */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .error-code {
            animation: float 4s ease-in-out infinite;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="error-code"><?= $_SERVER['REQUEST_URI']; ?></div>
        <h1 class="error-message">¡Huy! Página no encontrada</h1>
        <p class="description">
            Parece que el enlace que seguiste está roto o la página ha sido movida a una nueva ubicación.
        </p>
        <a href="<?= $config['site']['url']; ?>" class="btn-home">Volver al Inicio</a>
    </div>

</body>
</html>