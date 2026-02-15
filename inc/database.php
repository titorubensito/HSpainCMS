<?php
try {
    // Definimos $pdo (no $conn) para que coincida con el login
    $conn = new PDO(
        "mysql:host=" . $config['db']['host'] . ";dbname=" . $config['db']['name'] . ";charset=utf8mb4",
        $config['db']['user'],
        $config['db']['pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("<div style='background:#0a0a0a; color:#eee; padding:30px; border-radius:10px; border:1px solid #333; font-family:sans-serif; max-width:500px; margin:50px auto; box-shadow: 0 10px 30px rgba(0,0,0,0.5);'>
            <h2 style='color:#f87171; margin-top:0;'>Error de Conexión Premium</h2>
            <p>No se pudo establecer el enlace con <b>{$config['db']['name']}</b>.</p>
            <p style='font-size:14px; color:#888;'>Detalle: {$e->getMessage()}</p>
        </div>");
}