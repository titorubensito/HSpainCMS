<?php
    // Cargamos el núcleo
    require_once __DIR__ . '/core.php';

    // Configuración de seguridad
    $cron_key = "HabboSpain2026"; 
    // if(($_GET['key'] ?? '') !== $cron_key) {
    //     die("Acceso denegado.");
    // }

    // Estilos visuales
    echo '<style>
            body { font-family: "Courier New", monospace; background: #1a1a1a; color: #eee; padding: 20px; }
            .green { color: #2ecc71; font-weight: bold; }
            .red { color: #e74c3c; font-weight: bold; }
            .info { color: #3498db; }
          </style>';

    echo "<h2>HSpain Engine - JSON Generator</h2>";

    function saveCronJson($filename, $data) {
        $directory = JSON_PATH; 
        $fullPath = $directory . $filename;
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }
        
        $json_data = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
        if (file_put_contents($fullPath, $json_data)) {
            echo "<span class='green'>[OK]</span> Archivo generado: <span class='info'>$filename</span><br>";
        } else {
            echo "<span class='red'>[ERROR]</span> No se pudo escribir en: $fullPath<br>";
        }
    }

    // ESTADÍSTICAS GENERALES
    try {
        $serverStats = [
            "online" => $conn->query("SELECT COUNT(*) FROM users WHERE online = '1'")->fetchColumn(),
            "users"  => $conn->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            "rooms"  => $conn->query("SELECT COUNT(*) FROM rooms")->fetchColumn(),
            "guilds" => $conn->query("SELECT COUNT(*) FROM guilds")->fetchColumn(),
            "time"   => time()
        ];
        saveCronJson("hotel_stats.json", $serverStats);
    } catch (Exception $e) { echo "Error en Stats: " . $e->getMessage() . "<br>"; }


    // TOP 50 USUARIOS - Riqueza
    try {
        $sql = "SELECT username, look, motto, credits FROM users 
                WHERE rank < 7 
                ORDER BY credits DESC LIMIT 50";
        $players = $conn->query($sql)->fetchAll();
        saveCronJson("credits_ranking.json", $players);
    } catch (Exception $e) { echo "Error en Ranking Créditos: " . $e->getMessage() . "<br>"; }


    // TOP 50 USUARIOS - Respetos
    try {
        $sql = "SELECT u.username, u.look, s.respects_received 
                FROM users u
                INNER JOIN users_settings s ON u.id = s.user_id 
                WHERE s.respects_received > 0 AND u.rank < 7
                ORDER BY s.respects_received DESC 
                LIMIT 50";
                
        $stmt = $conn->query($sql);
        $respects = $stmt->fetchAll();
        
        saveCronJson("respects_ranking.json", $respects);
    } catch (Exception $e) { 
        echo "<span class='red'>[ERROR]</span> Ranking Respetos: " . $e->getMessage() . "<br>"; 
    }

    // SALAS MÁS POPULARES
    try {
        $sql = "SELECT id, name, owner_name, users, users_max 
                FROM rooms 
                WHERE users > 0 
                ORDER BY users DESC LIMIT 50";
        $rooms = $conn->query($sql)->fetchAll();
        saveCronJson("popular_rooms.json", $rooms);
    } catch (Exception $e) { echo "Error en Salas: " . $e->getMessage() . "<br>"; }


    // ÚLTIMAS NOTICIAS
    try {
        $sql = "SELECT n.id, n.title, n.slug, n.short_story, n.image, n.timestamp, u.username as author
                FROM cms_news n 
                INNER JOIN users u ON u.id = n.user_id 
                WHERE n.status = 'published' 
                ORDER BY n.id DESC LIMIT 10"; 
                
        $news = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        saveCronJson("news.json", $news);
    } catch (Exception $e) { 
        echo "Error en News: " . $e->getMessage(); 
    }

    // RANKING DE REFERIDOS
    try {
        $sql = "SELECT u.username, u.look, COUNT(r.id) as total_referrals 
                FROM users u
                INNER JOIN users_referrals r ON u.id = r.referrer_id 
                WHERE u.rank < 7
                GROUP BY u.id 
                ORDER BY total_referrals DESC 
                LIMIT 50";
                
        $referrals = $conn->query($sql)->fetchAll();
        saveCronJson("referrals_ranking.json", $referrals);
    } catch (Exception $e) { echo "Error en Ranking Referidos: " . $e->getMessage() . "<br>"; }

    // EVENTOS PROGRAMADOS
    try {
        $sql = "SELECT 
                    e.id, 
                    e.title, 
                    e.room_id, 
                    e.date_start, 
                    e.date_end, 
                    e.reward, 
                    u.username, 
                    u.look 
                FROM cms_events e
                INNER JOIN users u ON e.user_id = u.id
                ORDER BY e.date_start DESC 
                LIMIT 10";
                
        $stmt = $conn->query($sql);
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($events as &$event) {
            $event['reward'] = json_decode($event['reward'], true);
        }

        saveCronJson("last_events.json", $events);
        
    } catch (Exception $e) { 
        echo "Error en Cron de Eventos: " . $e->getMessage() . "<br>"; 
    }

    // --- SECCIÓN STAFF (Guardado en la carpeta 'rank') ---
    try {
        echo "<h3>Generando JSON de Staff y Roles...</h3>";

        // 1. Obtenemos los rangos que tienen nivel > 1
        $sqlRoles = "SELECT id, rank_name, badge FROM permissions WHERE level > 1 ORDER BY level DESC";
        $roles = $conn->query($sqlRoles)->fetchAll(PDO::FETCH_ASSOC);

        $staffData = [];

        foreach ($roles as $role) {
            $rankId = $role['id'];
            
            // 2. Buscamos TODOS los usuarios que pertenecen a este ID de rango
            $stmtStaff = $conn->prepare("
                SELECT id, username, look, motto, online, last_login, task 
                FROM users 
                WHERE rank = ? 
                ORDER BY online DESC, id ASC
            ");
            $stmtStaff->execute([$rankId]);
            $usersInRank = $stmtStaff->fetchAll(PDO::FETCH_ASSOC);

            // Debug: Esto te ayudará a ver qué está pasando en la consola del cron
            echo "Rango: <b>{$role['rank_name']}</b> (ID: $rankId) - Usuarios encontrados: " . count($usersInRank) . "<br>";

            if (empty($usersInRank)) continue;

            $members = [];
            foreach ($usersInRank as $user) {
                // 3. Obtenemos sus 4 placas equipadas
                $stmtBadges = $conn->prepare("
                    SELECT badge_code 
                    FROM users_badges 
                    WHERE user_id = ? AND slot_id > 0 
                    ORDER BY slot_id ASC 
                    LIMIT 4
                ");
                $stmtBadges->execute([$user['id']]);
                $badges = $stmtBadges->fetchAll(PDO::FETCH_COLUMN);

                $members[] = [
                    'username'    => $user['username'],
                    'look'        => $user['look'],
                    'motto'       => $user['motto'],
                    'online'      => $user['online'],
                    'task'        => $user['task'],
                    'last_online' => $user['last_login'],
                    'badges'      => $badges
                ];
            }

            $staffData[] = [
                'rank_name' => $role['rank_name'],
                'badge'     => $role['badge'],
                'members'   => $members
            ];
        }

        // Guardamos en la subcarpeta 'rank'
        saveCronJson("staff.json", $staffData, 'rank');

    } catch (Exception $e) {
        echo "<span class='red'>[ERROR]</span> Error generando Staff: " . $e->getMessage() . "<br>";
    }

    // RANKING DE OTRAS MONEDAS
    // Tipos comunes: 0 = Duckets, 5 = Diamantes, 101..105 = Estacionales/Puntos
    try {
        $stmtSettings = $conn->prepare("SELECT `value` FROM `emulator_settings` WHERE `key` = 'seasonal.types' LIMIT 1");
        $stmtSettings->execute();
        $settingsRow = $stmtSettings->fetch();

        if ($settingsRow) {
            $currency_types = explode(';', $settingsRow['value']);
            
            $currency_types = array_map('trim', $currency_types);

            foreach ($currency_types as $type) {
                if ($type === "") continue;

                $sqlCurrency = "SELECT u.username, u.look, c.amount 
                                FROM users u 
                                INNER JOIN users_currency c ON u.id = c.user_id 
                                WHERE c.type = ? AND u.rank < 7 AND c.amount > 0
                                ORDER BY c.amount DESC LIMIT 50";
                
                $stmtCurrency = $conn->prepare($sqlCurrency);
                $stmtCurrency->execute([$type]);
                $data = $stmtCurrency->fetchAll();
                
                if (!empty($data)) {
                    saveCronJson("currency_{$type}_ranking.json", $data);
                }
            }
            echo "<span class='green'>[OK]</span> Procesadas monedas desde DB: <span class='info'>" . $settingsRow['value'] . "</span><br>";
        } else {
            echo "<span class='red'>[ERROR]</span> No se encontró la configuración 'seasonal.types' en emulator_settings.<br>";
        }

    } catch (Exception $e) { 
        echo "<span class='red'>[ERROR]</span> Fallo al procesar monedas dinámicas: " . $e->getMessage() . "<br>"; 
    }

    echo "<br><p class='info'>Cron finalizado: " . date('Y-m-d H:i:s') . "</p>";
?>