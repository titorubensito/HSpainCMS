<?php

    header('Content-Type: application/json');
    require_once dirname(__DIR__, 2) . '/inc/core.php';
    if (!isset($_SESSION['id'])) {
        msg(false, 'No hay una sesión activa.');
    }

    $userId = $_SESSION['id'];

    try {
        $ssonow = generateSSO(); 
        $timestamp = time();

        $sql = "UPDATE users SET auth_ticket = :sso, last_online = :last_online WHERE id = :id";
        $stmt = $conn->prepare($sql);
        
        $result = $stmt->execute([
            ':sso'         => $ssonow,
            ':last_online' => $timestamp,
            ':id'          => $userId
        ]);

        if ($result) {
            msg(true, $ssonow); 
        } else {
            msg(false, 'Error al actualizar los datos en la base de datos.');
        }

    } catch (PDOException $e) {
        msg(false, 'Error crítico de base de datos.');
    } catch (Exception $e) {
        msg(false, 'Ocurrió un error inesperado en el servidor.');
    }

    exit;

?>