<?php

    require_once __DIR__ . '/layout/header.php';
    echo userSession(true);

?>

    <div class="me-content">
        <div class="me-content-inner">

            <?php require_once 'layout/events-h.php'; ?>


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
                            <!-- <span class="me-connection-time"><?= haceTiempo(user($_SESSION['id'], 'last_online')); ?></span> -->
                            <span class="me-connection-time">
                                <?= (user($_SESSION['id'], 'online') == 1) ? 'Conectado ahora' : haceTiempo(user($_SESSION['id'], 'last_online')); ?>
                            </span>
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
                        <a href="<?= $config['site']['url']; ?>/user/logout" class="btn btn-primary me-btn-icon me-btn-exit" type="button"></a>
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

                    $stmtOn = $conn->prepare("SELECT u.username, u.look, u.online, u.last_online FROM messenger_friendships f JOIN users u ON f.user_two_id = u.id WHERE f.user_one_id = ? AND u.online = '1' LIMIT 3");
                    $stmtOn->execute([$_SESSION['id']]);
                    $friendsOn = $stmtOn->fetchAll();

                    $limitOff = 3 - count($friendsOn);
                    $friendsOff = [];
                    if ($limitOff > 0) {
                        $stmtOff = $conn->prepare("SELECT u.username, u.look, u.online, u.last_online FROM messenger_friendships f JOIN users u ON f.user_two_id = u.id WHERE f.user_one_id = ? AND u.online = '0' ORDER BY u.last_online DESC LIMIT $limitOff");
                        $stmtOff->execute([$_SESSION['id']]);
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
                                    <img width="10" height="10" src="<?= $config['cdn']; ?>/img/<?= $indicator ?>" class="me-online-indicator">
                                    <div class="head-online" style="background: url('<?= $config['site']['avatar']; ?>/?figure=<?= $friend['look']; ?>&head_direction=2&gesture=sml&headonly=1');"></div>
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

            <?php require_once 'layout/news.php'; ?>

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
                        

                        $stmtOn = $conn->prepare("SELECT u.username, u.look, u.online, u.last_online FROM messenger_friendships f JOIN users u ON f.user_two_id = u.id WHERE f.user_one_id = ? AND u.online = '1' LIMIT 12");
                        $stmtOn->execute([$_SESSION['id']]);
                        $friendsOn = $stmtOn->fetchAll();

                        $limitOff = 12 - count($friendsOn);
                        $friendsOff = [];
                        if ($limitOff > 0) {
                            $stmtOff = $conn->prepare("SELECT u.username, u.look, u.online, u.last_online FROM messenger_friendships f JOIN users u ON f.user_two_id = u.id WHERE f.user_one_id = ? AND u.online = '0' ORDER BY u.last_online DESC LIMIT $limitOff");
                            $stmtOff->execute([$_SESSION['id']]);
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
                                    <div class="head-friends" style="background: url('<?= $config['site']['avatar']; ?>/?figure=<?= $friend['look']; ?>&head_direction=2&gesture=sml&headonly=1');"></div>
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
                            ORDER BY m.id ASC 
                            LIMIT 6
                        ");
                        $stmtMissions->execute([$_SESSION['id']]);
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

                                $placeholder = "data:image/webp;base64,UklGRq4CAABXRUJQVlA4WAoAAAAgAAAAIgAAIgAASUNDUMgBAAAAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADZWUDhMvwAAAC8igAgA36CgbSM3qOvtCeFpvIK2baS5vY8/rgOloG0bSX23ATiox3/+4///ved6dp3pEVQZ1eECQFm2jDGKFCNBPKQxY4yE0ACBzgAQgiGwjSTJSaO11pB/sGfiRfR/JgAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAPK7klxdTPFNyrcPOrd02KO2pV7HsPaY+7DsaaIAvz0SAA=="; 
                                
                                $missionImage = !empty($mission['image']) ? $mission['image'] : $placeholder;
                                ?>
                                <div class="me-achievement-item <?= $statusClass ?>">
                                    <div class="me-achievement-icon-box" style="margin-left: 5px;">
                                        <img width="35" height="35" 
                                            src="<?= $config['cdn']; ?>/img/<?= htmlspecialchars($mission['image']) ?>" 
                                            onerror="this.onerror=null; this.src='<?= $placeholder ?>';"
                                            alt="Mission Icon" 
                                            style="filter: drop-shadow(0px 0px 2px rgba(255,255,255,0.4));">
                                    </div>
                                    <div class="me-achievement-text">
                                        <span class="name" style="text-shadow: 0px 1px 2px rgba(0,0,0,0.5);">
                                            <?= htmlspecialchars($mission['name']); ?>
                                        </span>
                                        <span class="ach-progress">
                                            <?= htmlspecialchars($mission['description']); ?> (<?= $currentProgress ?>/<?= $mission['goal'] ?>)
                                        </span>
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
                            $stmt = $conn->prepare("SELECT badge_code, slot_id FROM users_badges WHERE user_id = ? ORDER BY slot_id DESC LIMIT 12");
                            $stmt->execute([$_SESSION['id']]);
                            $allBadges = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
                                        <img <?= $style ?> src="<?= $config['client']['badges']; ?>/<?= htmlspecialchars($badge['badge_code']); ?>.gif" alt="Badge">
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
                    <?php
                    $stmtMentions = $conn->prepare("
                        SELECT m.id, m.author_id, m.message, m.date, u.username, u.look 
                        FROM cms_mentions m 
                        JOIN users u ON m.author_id = u.id 
                        WHERE m.user_id = ? 
                        ORDER BY m.id DESC 
                        LIMIT 10
                    ");
                    $stmtMentions->execute([$_SESSION['id']]);
                    $mentions = $stmtMentions->fetchAll();

                    if (!empty($mentions)) {
                        foreach ($mentions as $mention) {
                            ?>
                            <div class="me-mention-item" title="<?= htmlspecialchars($mention['message'] ?? 'Te mencionó'); ?>">
                                <div class="mention-avatar-head" style="background: url('<?= $config['site']['avatar']; ?>/?figure=<?= $mention['look']; ?>&head_direction=2&gesture=sml&headonly=1');"></div>
                                <img width="16" height="14" src="<?= $config['cdn']; ?>/img/noti.png" style="margin-right: 5px;">
                                <span class="mention-name"><?= htmlspecialchars($mention['username']); ?></span>
                            </div>
                            <?php
                        }
                    } else {
                        ?>
                        <div class="me-mention-item no-mentions">
                           <span style="opacity: 0.6; font-size: 13px; margin: 5px auto;">No tienes nuevas menciones.</span>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>

        </div>
    </div>

    <script src="<?= $config['cdn']; ?>/bootstrap/js/bootstrap.min.js"></script>

    <?php require_once 'layout/footer.php'; ?>