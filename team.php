<?php

    require_once __DIR__ . '/layout/header.php';
    echo userSession(false);
    $staffData = get_json_data($json['staff']);

    // LOGICA DE EQUIPO: 1 = Principal (Rank >= 6), 2 = Secundario (Rank 4, 5)
    $teamType = isset($_GET['type']) ? (int)$_GET['type'] : 1;
    $rankFilter = ($teamType === 2) ? "id IN (4, 5)" : "id >= 6";
?>

<div class="me-content">
        <div class="me-content-inner">

            <!-- TEAM BUTTONS -->
            <div class="staff-team-buttons-row">
                <a href="<?= $config['site']['url']; ?>/equipo?type=1" style="text-decoration:none;">
                    <div class="staff-team-btn <?= ($teamType === 1) ? 'primary' : 'secondary' ?>">
                        <div class="staff-team-btn-text">
                            <span class="staff-team-btn-title">Equipo principal</span>
                        </div>
                    </div>
                </a>
                <a href="<?= $config['site']['url']; ?>/equipo?type=2" style="text-decoration:none;">
                    <div class="staff-team-btn <?= ($teamType === 2) ? 'primary' : 'secondary' ?>">
                        <div class="staff-team-btn-text">
                            <span class="staff-team-btn-title">Equipo secundario</span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- STAFF COLUMNS -->
            <div class="staff-columns">

                <!-- LEFT COLUMN: STAFF CATEGORIES -->
                <div class="staff-left-col">
                    <?php
                    $stmtRanks = $conn->prepare("SELECT id, rank_name, badge FROM permissions WHERE $rankFilter ORDER BY id DESC");
                    $stmtRanks->execute();
                    $ranks = $stmtRanks->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($ranks as $rank) {
                        /* QUITADO 'task' PORQUE NO EXISTE EN LA TABLA USERS */
                        $stmtUsers = $conn->prepare("SELECT id, username, look, online FROM users WHERE rank = ? ORDER BY id ASC");
                        $stmtUsers->execute([$rank['id']]);
                        $members = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);
                        if (empty($members)) continue;
                    ?>
                        <div class="staff-category-header">
                            <img class="img-fluid" width="32" height="34" src="<?= $config['client']['badges'] . '/' . $rank['badge'] ?>.gif" onerror="this.style.display='none';">
                            <span class="staff-category-title"><?= htmlspecialchars($rank['rank_name']) ?>s</span>
                        </div>

                        <div class="staff-cards-grid">
                            <?php 
                            foreach ($members as $member) {
                                $statusIcon = ($member['online'] == 1) ? 'online.png' : 'offline.png';
                                $stmtBadges = $conn->prepare("SELECT badge_code FROM users_badges WHERE user_id = ? AND slot_id > 0 ORDER BY slot_id ASC LIMIT 5");
                                $stmtBadges->execute([$member['id']]);
                                $userBadges = $stmtBadges->fetchAll(PDO::FETCH_COLUMN);
                            ?>
                                <div class="staff-card">
                                    <div class="staff-card-inner">
                                        <div class="staff-card-avatar">
                                            <div class="img-fluid avatar-friends" style="max-width: 64px; max-height: 110px; margin-top: -31px; background: url('<?= $config['site']['avatar'] ?>/?figure=<?= $member['look'] ?>&direction=2&head_direction=2&gesture=sml');"></div>
                                        </div>
                                        <div class="staff-card-info">
                                            <div class="staff-card-role-row">
                                                <span class="staff-card-role-name"><?= htmlspecialchars($rank['rank_name']) ?></span>
                                                <img class="img-fluid" width="34" height="32" src="<?= $config['cdn']; ?>/img/<?= $statusIcon ?>">
                                            </div>
                                            <div class="staff-card-user-row">
                                                <span class="staff-card-username"><?= htmlspecialchars($member['username']) ?></span>
                                            </div>
                                            <div class="staff-card-position-box">
                                                <span class="staff-card-position-text">
                                                    <?= htmlspecialchars($rank['rank_name']) ?> del Hotel
                                                </span>
                                            </div>
                                            <div class="staff-card-badges-row">
                                                <?php foreach ($userBadges as $badgeCode): ?>
                                                    <div class="staff-card-badge-box">
                                                        <img class="img-fluid" src="<?= $config['client']['badges'] . '/' . $badgeCode ?>.gif" title="<?= htmlspecialchars($badgeCode) ?>" onerror="this.parentElement.style.display='none';">
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
                <!-- RIGHT COLUMN: NEWS + CHALLENGES + VACANCIES -->
                <div class="staff-right-col">

                    <!-- NEWS BOX -->
                    <div class="staff-news-box">
                        <?php
                        try {
                            $stmt = $conn->prepare("
                                SELECT 
                                    n.id, n.title, n.image, 
                                    u.username as staff_name, u.look as staff_look 
                                FROM cms_news n
                                LEFT JOIN users u ON n.user_id = u.id
                                WHERE n.status = 'published' 
                                ORDER BY n.id DESC 
                                LIMIT 1
                            ");
                            $stmt->execute();
                            $latest_news = $stmt->fetch(PDO::FETCH_ASSOC);
                            $latest_news['short_story'] = $latest_news['title'];
                            $latest_news['slug'] = $latest_news['id'];
                        } catch(Exception $e) {
                            $latest_news = false;
                        }

                        if ($latest_news):
                            $placeholder = 'data:image/png;base64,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LeI5gRQCahAgQIDAoAUErEGP3+YJECBAgACBeQjkGrDmsVc1CRAgQIAAAQKdCAhYnTBbhAABAgTqELALApMJCFiTObmKAAECBAgQIDCxgIA1MZULCRBIIaAGAQIEhiAgYA1hyvZIgAABAgQIdCogYHXKnWIxNQgQIECAAIHcBQSs3CekPwIECBAgUIKAHlcICFgrODwhQIAAAQIECGxeQMDavKEKBAgQSCGgBgECFQkIWBUN01YIECBAgACBPAQErDzmoIsUAmoQIECAAIFMBASsTAahDQIECBAgQKAegeUBq55d2QkBAgQIECBAoEcBAatHfEsTIECAwCQCriFQnoCAVd7MdEyAAAECBAhkLiBgZT4g7RFIIaAGAQIECHQrIGB16201AtUKXHTHLc2eh7/WXPere5prf/mVZtfePUt7vep7d7bH43xcNzoR18S1cc87fvrFZse7rhidmvr3JV/4aLtG1IpHPB8VufIbd6w4F/3EuVgv1o3r4xF/x7E450GAAIHNCAhYE+m5iACB9QQiKL35thua5x94rHnsvZ9r/vPEM80Fn7yxvSXCzRnbtzVPfvq+9nxcF9dHkHnLp/a218Y9/zt6rHnrnR9u75n2R9R70/ve3uz/8v3t+od+8uvm3JuvWQp5W3bvaI785qn2XKz1xMfvbZe48PabmmP7D7bHo784GMfitwcBAgQ2IyBgbUbPvQQItALb33l5c/y5fzZP3/2D9vmTn7mvGYWYCDfHFkPMkUefao7+9k/t+bh+63lvbF635czm6OP722NHH3+62XL+OUuhqD24+CPebYqQtvhn+w5XvMu0/N2pOP78A/ua39/61cUAty+erlgnglwEvJcOHG7PLf8RfcYjjkV/0ee2S89r14ljHgSyF9BgtgIL2XamMQIEihE468KdzSsvn2hGH/fF73hXaXW4efngi80r/z7WxPVnXby73d9Lzxxqfx8/9GL7e3S8fbL44y/3/rjZetHOJj5a3HnLte07TqMgt3h67H+jGlEzgtzCG7Y1uz/07vZjwlFv426MMBjvpEXYGnfeMQIECEwqsDDpha4jQIDAegKvv/yC5h/3P9x+3BbvZsVHhKNwM+6+LbsX38Haeua4UyuORdg5/PN9zXkfeX9zzgeuap7/2aMrzq9+EqFu963Xtx89Pnvfg80obB34zi+WeouPJuO6pmmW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';
                            $news_image = !empty($latest_news['image']) ? $latest_news['image'] : $placeholder;
                            
                            $staff_avatar = $config['site']['avatar'] . "/?figure=" . $latest_news['staff_look'] . "&head_direction=3&gesture=sml&size=s";
                        ?>
                            <div class="me-news-promo" id="latestNewsBanner" style="background-image: url('<?= htmlspecialchars($news_image); ?>');">
                                
                                <img src="<?= htmlspecialchars($news_image); ?>" 
                                    style="display:none;" 
                                    onerror="document.getElementById('latestNewsBanner').style.backgroundImage = 'url(<?= $placeholder ?>)';"
                                    alt="check">

                                <div class="me-news-title-bar">
                                    <span class="me-news-title-text"><?= htmlspecialchars($latest_news['title']); ?></span>
                                </div>
                                
                                <div class="me-news-body">
                                    <div class="me-news-description">
                                        

                                        <span class="desc-text">
                                            <?php 
                                                $short_text = $latest_news['short_story'];
                                                echo (mb_strlen($short_text) > 25) 
                                                    ? htmlspecialchars(mb_substr($short_text, 0, 25)) . '...' 
                                                    : htmlspecialchars($short_text); 
                                            ?>
                                        </span>
                                    </div>
                                    <a href="<?= $config['site']['url']; ?>/noticias/<?= htmlspecialchars($latest_news['slug']); ?>" class="me-news-read-more">
                                        <span>¡Ver más!</span>
                                    </a>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="me-news-promo" style="display: flex; align-items: center; justify-content: center; background: #eee;">
                                <p>No hay noticias publicadas por el staff.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="staff-challenges-wrap">
                        <?php require_once 'layout/events-v.php'; ?>


                        <!-- VACANCIES -->
                        <div class="staff-vacancies-container">
                            <span class="staff-vacancies-title">¿Quieres ser parte del Equipo STAFF?</span>
                            <span class="staff-vacancies-desc">
                                En HSpain no solo construimos salas, construimos toda una comunidad. Siempre estamos buscando nuevos talentos para nuestro equipo administrativo.<br><br>
                                Si quieres ser parte de nuestro equipo puedes enviar tu solicitud al equipo donde te gustaría pertenecer.<br>
                                ¡Nos pondremos en contacto contigo pronto!
                            </span>
                            <div class="staff-vacancy-btn">
                                <span>Vacantes Equipo STAFF</span>
                                <img class="img-fluid" width="16" height="22" src="<?= $config['cdn']; ?>/img/arrow.png">
                            </div>
                            <div class="staff-vacancy-btn">
                                <span>Vacantes Equipo ALFA</span>
                                <img class="img-fluid" width="16" height="22" src="<?= $config['cdn']; ?>/img/arrow.png">
                            </div>
                            <div class="staff-vacancy-btn">
                                <span>Vacantes Equipo ENTRETENIMIENTO</span>
                                <img class="img-fluid" width="16" height="22" src="<?= $config['cdn']; ?>/img/arrow.png">
                            </div>
                        </div>
                    </div>

                </div><!-- end .staff-right-col -->

            </div><!-- end .staff-columns -->

        </div>
    </div>

<?php 

    require_once 'layout/footer.php'; 
    
?>