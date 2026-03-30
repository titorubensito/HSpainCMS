<div class="me-banners-row" style="align-items: center;">
    <?php 
    try {
        $stmt = $conn->prepare("SELECT title, date_start FROM cms_events ORDER BY id ASC LIMIT 3");
        $stmt->execute();
        $top_eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) { $top_eventos = []; }

    if (empty($top_eventos)) { 
        $top_eventos = [
            ['title' => '¡El barco más rápido!', 'date_start' => date('Y-m-d H:i:s', strtotime('+1 day +2 hours'))],
            ['title' => 'Legendario ¡Pulpo azul!', 'date_start' => date('Y-m-d H:i:s', strtotime('+3 hours'))],
            ['title' => '¡Atrapa al pez volador!', 'date_start' => date('Y-m-d H:i:s', strtotime('+12 hours'))]
        ];
    }

    $subtitles = [
        "¿Eres el más veloz? ven y pruébalo.",
        "Se aproxima el evento, ¡Correee!",
        "Se aproxima el evento, ¡Correee!",
    ];

    // Usamos la fecha del primer evento para el contador
    $countdown_target = strtotime($top_eventos[0]['date_start']) * 1000;

    foreach ($top_eventos as $index => $evento):
        $icon = $config['cdn'] . "/img/" . ($index + 1) . ".png";
        $subtitle = $subtitles[$index] ?? "¡No te lo pierdas!";
    ?>
        <div class="me-banner-reto">
            <img src="<?= $icon ?>" style="max-height:48px; max-width:56px; object-fit:contain;" onerror="this.style.display='none'">
            <div class="me-banner-reto-text">
                <span class="title"><?= htmlspecialchars($evento['title']) ?></span>
                <span class="subtitle"><?= htmlspecialchars($subtitle) ?></span>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- CONTADOR DE TIEMPO -->
    <div id="event-countdown" style="display:flex; gap:4px; align-items:flex-start; justify-content:center; height:78px; padding-top:10px; overflow:visible; flex-shrink:0;">
        <div class="countdown-unit">
            <div class="countdown-box"><span id="cd-days" class="countdown-num">00</span></div>
            <span class="countdown-label">Días</span>
        </div>
        <span class="countdown-sep">:</span>
        <div class="countdown-unit">
            <div class="countdown-box"><span id="cd-hours" class="countdown-num">00</span></div>
            <span class="countdown-label">Horas</span>
        </div>
        <span class="countdown-sep">:</span>
        <div class="countdown-unit">
            <div class="countdown-box"><span id="cd-mins" class="countdown-num">00</span></div>
            <span class="countdown-label">Min.</span>
        </div>
        <span class="countdown-sep">:</span>
        <div class="countdown-unit">
            <div class="countdown-box"><span id="cd-secs" class="countdown-num">00</span></div>
            <span class="countdown-label">Seg.</span>
        </div>
    </div>
</div>

<style>
.countdown-unit {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 3px;
}
.countdown-box {
    background: url('<?= $config['cdn'] ?>/img/recuadro-pequeño.png') center no-repeat;
    background-size: 100% 100%;
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.countdown-num {
    color: #1a1a2e;
    font-family: 'Segoe UI Bold', sans-serif;
    font-size: 19px;
    font-weight: bold;
    line-height: 1;
}
.countdown-label {
    color: #ffffff;
    font-size: 9px;
    text-align: center;
    text-shadow: 0 1px 2px rgba(0,0,0,0.9);
    font-family: 'Segoe UI Bold', sans-serif;
}
.countdown-sep {
    color: #ffffff;
    font-size: 22px;
    font-weight: bold;
    line-height: 1;
    margin-top: 0;
    margin-bottom: 14px; /* compensar la altura del label para centrarse con la caja */
    text-shadow: 0 1px 3px rgba(0,0,0,0.6);
    align-self: center;
}
</style>

<script>
(function() {
    var target = <?= $countdown_target ?>;
    function tick() {
        var now = Date.now();
        var diff = target - now;
        if (diff < 0) diff = 0;
        var days  = Math.floor(diff / 86400000);
        var hours = Math.floor((diff % 86400000) / 3600000);
        var mins  = Math.floor((diff % 3600000) / 60000);
        var secs  = Math.floor((diff % 60000) / 1000);
        var pad = function(n){ return n < 10 ? '0'+n : n; };
        document.getElementById('cd-days').textContent  = pad(days);
        document.getElementById('cd-hours').textContent = pad(hours);
        document.getElementById('cd-mins').textContent  = pad(mins);
        document.getElementById('cd-secs').textContent  = pad(secs);
    }
    tick();
    setInterval(tick, 1000);
})();
</script>