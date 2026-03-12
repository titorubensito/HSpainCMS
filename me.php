<?php

    require_once __DIR__ . '/layout/header.php';
    echo userSession(true);
    // --- En me.php ---
    $userJsonFile = JSON_PATH . "users/me-{$_SESSION['id']}.json";

    if (!file_exists($userJsonFile)) {
        // Si no existe, lo generamos ahora mismo
        $me = generateUserJson($_SESSION['id']);
    } else {
        // Si existe, lo leemos normalmente
        $me = json_decode(file_get_contents($userJsonFile), true);
    }

?>

    <div class="me-content">
        <div class="me-content-inner">

            <div class="me-banners-row">
                <?php 
                $eventos = get_json_data($json['events']); 
                $top_eventos = array_slice($eventos, 0, 3);

                if (empty($top_eventos)) { 
                ?>
                    <p>No hay eventos programados.</p>
                <?php 
                } else { 
                    foreach ($top_eventos as $index => $evento) {
                        $icon = $config['cdn'] . "/img/" . ($index + 1) . ".png"; 
                        $reward_types = array_column($evento['reward'], 'type');
                        if (in_array('badge', $reward_types)) {
                            foreach ($evento['reward'] as $r) {
                                if ($r['type'] === 'badge') {
                                    $icon = $config['client']['badges'] . '/' . $r['value'] . ".gif";
                                    break; 
                                }
                            }
                        } else if (in_array('diamonds', $reward_types)) {
                            $icon = $config['client']['diamonds'];
                        } else if (in_array('furniture', $reward_types)) {
                            foreach ($evento['reward'] as $r) {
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
                                <img width="56" height="53" src="<?= $icon; ?>" alt="Reward Icon" style="object-fit: contain;">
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

            <!-- USER DATA CONTAINER -->
            <div class="me-user-container">
                <div class="me-user-info">
                    <div class="me-user-avatar">
                        <img class="img-fluid keko-img" src="<?php echo $config['site']['avatar']; ?>?figure=<?= user($_SESSION['id'], 'look'); ?>&direction=2&head_direction=2&action=&gesture=nrm">
                        <img class="img-fluid" width="60" height="46" src="<?= $config['cdn']; ?>/img/form.png">
                    </div>
                    <div class="me-user-details">
                        <span class="me-user-name">¡Hola, Tripulante!</span>
                        <div class="me-user-status-row">
                            <img class="img-fluid" width="16" height="20" src="<?= $config['cdn']; ?>/img/user1.png">
                            <span><?= user($_SESSION['id'], 'username'); ?></span>
                            <img class="img-fluid" width="21" height="22" src="<?= $config['cdn']; ?>/img/verificado.png">
                        </div>
                        <div class="me-connection-box">
                            <div class="me-connection-row">
                                <img class="img-fluid" width="20" height="20" src="<?= $config['cdn']; ?>/img/reloj.png">
                                <span class="me-connection-label"><span class="normal">Conexión</span>:</span>
                            </div>
                            <span class="me-connection-time"><?= haceTiempo(user($_SESSION['id'], 'last_login')); ?></span>
                        </div>
                        <a href="<?= $config['site']['url']; ?>/client" class="btn btn-primary me-btn-enter-user" type="button">
                            ¡Entrar ya!<img class="img-fluid" width="36" height="35" src="<?= $config['cdn']; ?>/img/entrar.png">&nbsp;
                        </a>
                    </div>
                </div>
                <div class="me-user-balance">
                    <div class="me-balance-title">
                        <img class="img-fluid" width="17" height="19" src="<?= $config['cdn']; ?>/img/monedero.png">
                        <span>Tu balance</span>
                    </div>
                    <div class="me-balance-list">
                        <div class="me-balance-item">
                            <img width="37" height="35" src="<?= $config['cdn']; ?>/img/credits.png">
                            <div class="me-balance-item-text">
                                <span>Créditos</span>
                                <span class="value"><?= balance($_SESSION['id'], 'credits'); ?></span>
                            </div>
                        </div>
                        <div class="me-balance-item">
                            <img width="37" height="36" src="<?= $config['cdn']; ?>/img/diamantes.png">
                            <div class="me-balance-item-text">
                                <span>Diamantes</span>
                                <span class="value"><?= balance($_SESSION['id'], 'diamonds'); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="me-user-actions">
                        <button class="btn btn-primary me-btn-icon me-btn-exit" type="button"></button>
                        <button class="btn btn-primary me-btn-icon me-btn-help" type="button"></button>
                        <button class="btn btn-primary me-btn-icon me-btn-settings" type="button"></button>
                    </div>
                </div>
            </div>

            <!-- ONLINE FRIENDS -->
            <div class="me-friends-online-container">
                <div class="me-section-header">
                    <div class="me-section-header-inner">
                        <img class="img-fluid" width="41" height="22" src="<?= $config['cdn']; ?>/img/amigos.png">
                        <span class="me-section-title">Amigos</span>
                    </div>
                </div>
                <div>
                    <?php
                    $userId = $_SESSION['id'];

                    if (!function_exists('getRelativeTime')) {
                        function getRelativeTime($ts) {
                            if ($ts <= 0) return "Nunca";
                            $diff = time() - $ts;
                            if ($diff < 1) return 'ahora mismo';
                            $intervals = [
                                31536000 => 'año', 2592000 => 'mes', 604800 => 'semana',
                                86400 => 'día', 3600 => 'h', 60 => 'min', 1 => 'seg'
                            ];
                            foreach ($intervals as $sec => $str) {
                                $d = $diff / $sec;
                                if ($d >= 1) {
                                    $r = round($d);
                                    $unit = ($r > 1) ? ($str == 'mes' ? 'meses' : $str . 's') : $str;
                                    return 'hace ' . $r . ' ' . $unit;
                                }
                            }
                        }
                    }

                    $stmtOn = $conn->prepare("SELECT u.username, u.look, u.online, u.last_online FROM messenger_friendships f JOIN users u ON f.user_two_id = u.id WHERE f.user_one_id = ? AND u.online = '1' LIMIT 3");
                    $stmtOn->execute([$userId]);
                    $friendsOn = $stmtOn->fetchAll();

                    $limitOff = 3 - count($friendsOn);
                    $friendsOff = [];
                    if ($limitOff > 0) {
                        $stmtOff = $conn->prepare("SELECT u.username, u.look, u.online, u.last_online FROM messenger_friendships f JOIN users u ON f.user_two_id = u.id WHERE f.user_one_id = ? AND u.online = '0' ORDER BY u.last_online DESC LIMIT $limitOff");
                        $stmtOff->execute([$userId]);
                        $friendsOff = $stmtOff->fetchAll();
                    }

                    $allFriends = array_merge($friendsOn, $friendsOff);

                    if (!empty($allFriends)) {
                        foreach ($allFriends as $friend) {
                            
                            if ($friend['online'] == '1') {
                                $statusText = "Online";
                                $indicator = "on.png";
                                $style = "";
                            } else {
                                $statusText = getRelativeTime($friend['last_online']);
                                $indicator = "off.png";
                                $style = 'style="filter: grayscale(1); opacity: 0.7;"';
                            }
                            ?>
                            <div class="me-friend-online-item" <?= $style ?>>
                                <div class="me-friend-avatar-box">
                                    <!-- <img src="<?= $config['site']['avatar']; ?>/?figure=<?= $friend['look']; ?>&head_direction=3&gesture=sml&headonly=1"> -->
                                    <img width="10" height="10" src="<?= $config['cdn']; ?>/img/<?= $indicator ?>" class="me-online-indicator">
                                    <div class="avatar-head" style="background: url('<?= $config['site']['avatar']; ?>/?figure=<?= $friend['look']; ?>&head_direction=2&gesture=sml');"></div>
                                </div>
                                <div class="me-friend-label">
                                    <span class="name"><?= htmlspecialchars($friend['username']); ?></span>
                                    <span class="status"><?= $statusText ?></span>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        ?>
                        <div class="me-friend-online-item">
                            <div class="me-friend-label" style="margin-left: 10px;">
                                <span class="status">No tienes amigos agregados</span>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>

            <!-- NEWS -->
            <?php
                $news_data = get_json_data($json['news']);
                $latest_news = $news_data[0] ?? null;
            ?>
            <div class="me-news-container">
                <div class="me-news-promo" style="background-image: url('<?= htmlspecialchars($latest_news['image'] ?: 'https://placehold.co/600x252?text=' . $config['site']['name']); ?>');">
                    <div class="me-news-title-bar">
                        <span class="me-news-title-text"><?= htmlspecialchars($latest_news['title']); ?></span>
                    </div>
                    <div class="me-news-body">
                        <div class="me-news-description">
                            <span class="desc-title">voto x quitar esto</span>
                            <span class="desc-text">
                                <?= (mb_strlen($latest_news['short_story']) > 25) 
                                    ? htmlspecialchars(mb_substr($latest_news['short_story'], 0, 25)) . '...' 
                                    : htmlspecialchars($latest_news['short_story']); 
                                ?>
                            </span>
                        </div>
                        <a href="<?= $config['site']['url']; ?>/noticias/<?= htmlspecialchars($latest_news['slug']); ?>" class="me-news-read-more">
                            <span>¡Ver más!</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- MY FRIENDS -->
            <div class="me-my-friends-container">
                <div class="me-section-header h39">
                    <div class="me-section-header-inner with-padding">
                        <img class="img-fluid" width="31" height="24" src="<?= $config['cdn']; ?>/img/misamigos.png">
                        <span class="me-section-title">Mis amigos</span>
                    </div>
                </div>
                <div>
                    <div class="me-friends-grid">
                        <?php
                        $userId = $_SESSION['id'];

                        if (!function_exists('getRelativeTime')) {
                            function getRelativeTime($ts) {
                                if ($ts <= 0) return "Nunca";
                                $diff = time() - $ts;
                                if ($diff < 1) return 'ahora mismo';
                                $intervals = [
                                    31536000 => 'año', 2592000 => 'mes', 604800 => 'semana',
                                    86400 => 'día', 3600 => 'hora', 60 => 'minuto', 1 => 'segundo'
                                ];
                                foreach ($intervals as $sec => $str) {
                                    $d = $diff / $sec;
                                    if ($d >= 1) {
                                        $r = round($d);
                                        $unit = ($r > 1) ? ($str == 'mes' ? 'meses' : $str . 's') : $str;
                                        return 'hace ' . $r . ' ' . $unit;
                                    }
                                }
                            }
                        }

                        $stmtOn = $conn->prepare("SELECT u.username, u.look, u.online, u.last_online FROM messenger_friendships f JOIN users u ON f.user_two_id = u.id WHERE f.user_one_id = ? AND u.online = '1' LIMIT 12");
                        $stmtOn->execute([$userId]);
                        $friendsOn = $stmtOn->fetchAll();

                        $limitOff = 12 - count($friendsOn);
                        $friendsOff = [];
                        if ($limitOff > 0) {
                            $stmtOff = $conn->prepare("SELECT u.username, u.look, u.online, u.last_online FROM messenger_friendships f JOIN users u ON f.user_two_id = u.id WHERE f.user_one_id = ? AND u.online = '0' ORDER BY u.last_online DESC LIMIT $limitOff");
                            $stmtOff->execute([$userId]);
                            $friendsOff = $stmtOff->fetchAll();
                        }

                        $allFriends = array_merge($friendsOn, $friendsOff);

                        if (!empty($allFriends)) {
                            foreach ($allFriends as $friend) {
                                
                                if ($friend['online'] == '1') {
                                    $classOffline = "";
                                    $title = htmlspecialchars($friend['username']) . " - ¡Conectado ahora!";
                                } else {
                                    $classOffline = "offline";
                                    $title = htmlspecialchars($friend['username']) . " - " . getRelativeTime($friend['last_online']);
                                }
                                ?>
                                <div class="me-friend-box <?= $classOffline ?>" title="<?= $title ?>">
                                    <!-- <img src="<?= $config['site']['avatar']; ?>/?figure=<?= $friend['look']; ?>&head_direction=3&gesture=sml&headonly=1"> -->
                                    <div class="avatar-friends" style="background: url('<?= $config['site']['avatar']; ?>/?figure=<?= $friend['look']; ?>&head_direction=2&gesture=sml');"></div>
                                </div>
                                <?php
                            }
                        } else {
                            for ($i = 0; $i < 4; $i++) {
                                ?>
                                <div class="me-friend-box offline"><img width="29" height="40" src="<?= $config['cdn']; ?>/img/kekocabesa.png"></div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- DAILY ACHIEVEMENTS -->
            <div class="me-achievements-container">
                <div class="me-section-header h39 with-margin">
                    <div class="me-section-header-inner with-padding-40">
                        <img width="35" height="35" src="<?= $config['cdn']; ?>/img/task.png">
                        <span class="me-section-title">Logros diarios</span>
                    </div>
                </div>
                <div>
                    <div class="me-achievements-grid">
                        <?php
                        $userId = $_SESSION['id'];

                        $stmtMissions = $conn->prepare("
                            SELECT 
                                m.id, 
                                m.name, 
                                m.description, 
                                m.image, 
                                m.task as goal, 
                                COALESCE(um.task, 0) as current
                            FROM battle_pass_missions m
                            LEFT JOIN battle_pass_users_missions um ON m.id = um.mission_id AND um.user_id = ?
                            WHERE m.id > 0 
                            ORDER BY m.id ASC 
                            LIMIT 6
                        ");
                        $stmtMissions->execute([$userId]);
                        $missions = $stmtMissions->fetchAll();

                        if (!empty($missions)) {
                            foreach ($missions as $mission) {
                                if ($mission['current'] >= $mission['goal']) {
                                    $statusClass = "completed";
                                    $currentProgress = $mission['goal'];
                                } else {
                                    $statusClass = "incomplete";
                                    $currentProgress = $mission['current'];
                                }
                                ?>
                                <div class="me-achievement-item <?= $statusClass ?>">
                                    <div>
                                        <img width="35" height="35" src="<?= htmlspecialchars($mission['image']) ?>">
                                    </div>
                                    <div class="me-achievement-text">
                                        <span class="name"><?= htmlspecialchars($mission['name']); ?></span>
                                        <span class="ach-progress"><?= htmlspecialchars($mission['description']); ?> (<?= $currentProgress ?>/<?= $mission['goal'] ?>)</span>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            ?>
                            <div class="me-achievement-item incomplete">
                                <div class="me-achievement-text">
                                    <span class="name">No hay misiones</span>
                                    <span class="ach-progress">Vuelve más tarde</span>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- MY BADGES -->
            <div class="me-badges-container">
                <div class="me-section-header h39">
                    <div class="me-section-header-inner with-padding">
                        <img class="img-fluid" width="31" height="24" src="<?= $config['cdn']; ?>/img/misamigos.png">
                        <span class="me-section-title">Mis placas</span>
                    </div>
                </div>
                <div>
                    <div class="me-badges-grid">
                        <?php
                        $userId = $_SESSION['id'];

                        $stmtEquipped = $conn->prepare("SELECT badge_code, slot_id FROM users_badges WHERE user_id = ? AND slot_id > 0 ORDER BY slot_id ASC LIMIT 12");
                        $stmtEquipped->execute([$userId]);
                        $equipped = $stmtEquipped->fetchAll();

                        $limitInv = 12 - count($equipped);
                        $inventory = [];
                        if ($limitInv > 0) {
                            $stmtInv = $conn->prepare("SELECT badge_code, slot_id FROM users_badges WHERE user_id = ? AND slot_id = 0 LIMIT $limitInv");
                            $stmtInv->execute([$userId]);
                            $inventory = $stmtInv->fetchAll();
                        }

                        $allBadges = array_merge($equipped, $inventory);
                        $totalDisplayed = 0;

                        if (!empty($allBadges)) {
                            foreach ($allBadges as $badge) {
                                $totalDisplayed++;
                                
                                if ($badge['slot_id'] > 0) {
                                    $style = "";
                                    $title = "Placa equipada";
                                } else {
                                    $style = 'style="opacity: 0.5; filter: grayscale(0.8);"';
                                    $title = "En el inventario (No puesta)";
                                }
                                ?>
                                <div class="me-badge-box filled" title="<?= $title ?>: <?= htmlspecialchars($badge['badge_code']) ?>">
                                    <img <?= $style ?> src="<?= $config['client']['badges']; ?>/<?= htmlspecialchars($badge['badge_code']); ?>.gif">
                                </div>
                                <?php
                            }
                        }

                        if ($totalDisplayed < 12) {
                            $remaining = 12 - $totalDisplayed;
                            for ($i = 0; $i < $remaining; $i++) {
                                ?>
                                <div class="me-badge-box empty"></div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- MENTIONS -->
            <div class="me-mentions-container">
                <div class="me-section-header h39">
                    <div class="me-section-header-inner with-padding">
                        <img class="img-fluid" width="26" height="32" src="<?= $config['cdn']; ?>/img/notif.png">
                        <span class="me-section-title">Menciones</span>
                    </div>
                </div>
                <div class="me-mentions-list">
                    <div class="me-mention-item">
                        <img class="img-fluid" width="16" height="14" src="<?= $config['cdn']; ?>/img/noti.png">
                        <span>Usuario</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="<?= $config['cdn']; ?>/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
