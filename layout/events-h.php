<div class="me-banners-row">
    <?php 
    $stmt = $conn->prepare("SELECT title, room_id, date_start, reward FROM cms_events ORDER BY id DESC LIMIT 3");
    $stmt->execute();
    $top_eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($top_eventos)) { 
    ?>
        <p>No hay eventos programados.</p>
    <?php 
    } else { 
        foreach ($top_eventos as $index => $evento) {
            $rewards = json_decode($evento['reward'], true) ?? [];
            $icon = $config['cdn'] . "/img/" . ($index + 1) . ".png"; 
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
    ?>
            <div class="me-banner-reto" onclick="window.location.href = '<?= $config['site']['url']; ?>/client?room=<?= $evento['room_id']; ?>';">
                <div>
                    <img style="max-width: 56px; max-height: 53px; object-fit: contain;" src="<?= $icon; ?>" alt="Reward Icon">
                </div>
                <div class="me-banner-reto-text">
                    <span class="title"><?= htmlspecialchars($evento['title']); ?></span>
                    <span class="subtitle">Inicia: <?= date('H:i', strtotime($evento['date_start'])); ?> <?= $texto_final; ?></span>
                </div>
            </div>
    <?php 
        }
    } 
    ?>
</div>