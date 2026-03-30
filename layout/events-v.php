    <?php 
    // Consultamos los eventos incluyendo la información del staff (username y look)
    try {
        $stmt = $conn->prepare("
            SELECT 
                e.title, e.room_id, e.date_start, e.reward, 
                u.username as staff_name, u.look as staff_look 
            FROM cms_events e
            LEFT JOIN users u ON e.user_id = u.id
            ORDER BY e.id DESC 
            LIMIT 3
        ");
        $stmt->execute();
        $top_eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        $top_eventos = [];
    }

    if (empty($top_eventos)) { 
    ?>
        <p>No hay eventos programados.</p>
    <?php 
    } else { 
        foreach ($top_eventos as $index => $evento) {
            $rewards = json_decode($evento['reward'], true) ?? [];
            
            // 1. Imagen base de respaldo (1.png, 2.png, etc.)
            $placeholder = $config['cdn'] . "/img/" . ($index + 1) . ".png"; 
            $icon = $placeholder; 

            // Lógica de iconos según el premio (Badge, Diamonds, Furniture)
            $reward_types = array_column($rewards, 'type');
            if (in_array('badge', $reward_types)) {
                foreach ($rewards as $r) {
                    if ($r['type'] === 'badge') {
                        $icon = $config['client']['badges'] . '/' . $r['value'] . ".gif";
                        break; 
                    }
                }
            } else if (in_array('diamonds', $reward_types)) {
                $icon = $config['client']['diamonds'];
            } else if (in_array('furniture', $reward_types)) {
                foreach ($rewards as $r) {
                    if ($r['type'] === 'furniture') {
                        $icon = $config['client']['hof_furni'] . '/' . $r['value'] . '_icon.png';
                        break;
                    }
                }
            }

            $texto_final = ($index % 2 == 0) ? "¡No te lo pierdas!" : "¡Correee!";
            
            // URL del avatar del staff
            $staff_avatar = $config['site']['avatar'] . "/?figure=" . $evento['staff_look'] . "&head_direction=3&gesture=sml&size=s";
    ?>
            <div class="staff-challenge-banner" onclick="window.location.href = '<?= $config['site']['url']; ?>/client?room=<?= $evento['room_id']; ?>';">
                <div class="staff-info-box">
                    <img class="reward-icon" src="<?= htmlspecialchars($icon); ?>" 
                         onerror="this.onerror=null; this.src='<?= $placeholder ?>';" 
                         alt="Reward">
                    
                </div>

                <div class="staff-challenge-text">
                    <span class="staff-challenge-title"><?= htmlspecialchars($evento['title']); ?></span>
                    <span class="staff-challenge-subtitle">
                        Inicia: <?= date('H:i', strtotime($evento['date_start'])); ?> <?= $texto_final; ?>
                    </span>
                </div>
            </div>
    <?php 
        }
    } 
    ?>