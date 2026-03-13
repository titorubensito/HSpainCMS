<?php

    require_once __DIR__ . '/layout/header.php';
    echo userSession(false);
    $staffData = get_json_data($json['staff']);
    
?>

<div class="me-content">
        <div class="me-content-inner">

            <!-- TEAM BUTTONS -->
            <div class="staff-team-buttons-row">
                <div class="staff-team-btn primary">
                    <div class="staff-team-btn-text">
                        <span class="staff-team-btn-title">Equipo principal</span>
                    </div>
                </div>
                <div class="staff-team-btn secondary">
                    <div class="staff-team-btn-text">
                        <span class="staff-team-btn-title">Equipo secundario</span>
                    </div>
                </div>
            </div>

            <!-- STAFF COLUMNS -->
            <div class="staff-columns">

                <!-- LEFT COLUMN: STAFF CATEGORIES -->
                <div class="staff-left-col">

                    <?php foreach ($staffData as $rank){ ?>
                    <div class="staff-category-header">
                        <img class="img-fluid" width="32" height="34" src="<?= $config['client']['badges'] . '/' . $rank['badge'] ?>.gif">
                        <span class="staff-category-title"><?= htmlspecialchars($rank['rank_name']) ?>s</span>
                    </div>
                    <div class="staff-cards-grid">
                        <?php foreach ($rank['members'] as $member){
                            $statusIcon = ($member['online'] == 1) ? 'online.png' : 'offline.png';
                        ?>
                        <div class="staff-card">
                            <div class="staff-card-inner">
                                <div class="staff-card-avatar">
                                    <div class="img-fluid avatar-friends" width="29" height="81" style="max-width: 64px;max-height: 110px;margin-top: -31px;background: url('<?= $config['site']['avatar'] ?>/?figure=<?= $member['look'] ?>&direction=2&head_direction=2');"></div>
                                </div>
                                <div class="staff-card-info">
                                    <!-- <img class="staff-card-flag" width="26" height="20" src="<?= $config['cdn']; ?>/img/spain.png"> -->
                                    <div class="staff-card-role-row">
                                        <span class="staff-card-role-name"><?= htmlspecialchars($rank['rank_name']) ?></span>
                                        <img class="img-fluid" width="34" height="32" src="<?= $config['cdn']; ?>/img/<?= $statusIcon ?>">
                                    </div>
                                    <div class="staff-card-user-row">
                                        <span class="staff-card-username"><?= htmlspecialchars($member['username']) ?></span>
                                        <!-- <img class="img-fluid" width="94" height="16" src="<?= $config['cdn']; ?>/img/tagadm.png"> -->
                                    </div>
                                    <div class="staff-card-position-box">
                                        <span class="staff-card-position-text"><?= htmlspecialchars($member['task'] ?? htmlspecialchars($rank['rank_name']) . ' del Hotel') ?></span>
                                    </div>
                                    <div class="staff-card-badges-row">
                                        <?php foreach ($member['badges'] as $badgeCode): ?>
                                            <div class="staff-card-badge-box">
                                                <img class="img-fluid" src="<?= $config['client']['badges'] . '/' . $badgeCode ?>.gif" title="<?= $badgeCode ?>">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <?php } ?>


                </div><!-- end .staff-left-col -->

                <!-- RIGHT COLUMN: NEWS + CHALLENGES + VACANCIES -->
                <div class="staff-right-col">

                    <!-- NEWS BOX -->
                    <?php
                        $news_data = get_json_data($json['news']);
                        $latest_news = $news_data[0] ?? null;
                    ?>
                    <div class="staff-news-box">
                        <div class="me-news-promo" style="background-image: url('<?= htmlspecialchars($latest_news['image'] ?: 'https://placehold.co/600x252?text=' . $config['site']['name']); ?>');">
                            <div class="me-news-title-bar">
                                <span class="me-news-title-text"><?= htmlspecialchars($latest_news['title']); ?></span>
                            </div>
                            <div class="me-news-body">
                                <div class="me-news-description">
                                    <!-- <span class="desc-title">¡El evento más esperado!</span> -->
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

                    <div class="staff-challenges-wrap">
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
                        <div class="staff-challenge-banner" onclick="window.location.href = '<?= $config['site']['url']; ?>/client?room=<?= $evento['room_id']; ?>';">
                            <div><img style="max-width: 56px;max-height: 53px;" src="<?= $icon; ?>"></div>
                            <div class="staff-challenge-text">
                                <span class="staff-challenge-title"><?= htmlspecialchars($evento['title']); ?></span>
                                <span class="staff-challenge-subtitle">Inicia: <?= date('H:i', strtotime($evento['date_start'])); ?> <?= $texto_final; ?></span>
                            </div>
                        </div>
                    <?php 
                        }
                    } 
                    ?>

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