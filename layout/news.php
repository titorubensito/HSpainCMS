<?php
    try {
        $stmt = $conn->prepare("SELECT id, title, image, short_story FROM cms_news WHERE status = 'published' ORDER BY id DESC LIMIT 1");
        $stmt->execute();
        $latest_news = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        $latest_news = false;
    }

    if ($latest_news):
        $news_image = $config['cdn'] . '/img/promo_jetset.png';
        $news_title = $latest_news['title'] ?? '¡Bienvenidos a HSpain!';
        $news_short = $latest_news['short_story'] ?? 'Se aproxima una ola de novedades...';
?>
    <div class="me-news-container">
        <div class="me-news-promo" 
             id="newsPromoBanner"
             style="background-image: url('<?= $news_image ?>'); background-size: cover; background-position: center;">
            
            <div class="me-news-title-bar">
                <span class="me-news-title-text"><?= htmlspecialchars($news_title); ?></span>
            </div>
            <div class="me-news-body">
                <div class="me-news-description">
                    <span class="desc-text">
                        <?= (mb_strlen($news_short) > 35) ? htmlspecialchars(mb_substr($news_short, 0, 35)) . '...' : htmlspecialchars($news_short); ?>
                    </span>
                </div>
                <a href="<?= $config['site']['url']; ?>/noticias/<?= $latest_news['id']; ?>" class="me-news-read-more">
                    <span>¡Ver más!</span>
                </a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="me-news-container">
        <p style="text-align:center; padding: 20px; color: white;">No hay noticias disponibles por ahora.</p>
    </div>
<?php endif; ?>