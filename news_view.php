<?php

    require_once __DIR__ . '/inc/core.php';
    $slug = $_GET['slug'] ?? '';
    if (empty($slug)) {
        header("Location: " . $config['site']['url'] . "/index");
        exit;
    }
    try {
        $stmt = $conn->prepare("
            SELECT n.*, u.username, u.look 
            FROM cms_news n 
            LEFT JOIN users u ON u.id = n.user_id 
            WHERE n.slug = ? AND n.status = 'published' 
            LIMIT 1
        ");
        $stmt->execute([$slug]);
        $news = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$news) {
            die("La noticia no existe o ha sido eliminada.");
        }
    } catch (Exception $e) {
        die("Error al cargar la noticia.");
    }
    $fecha = date("d M, Y", $news['timestamp']);
    $page_title = $news['title'] . " - " . $config['site']['name']; 
    
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?= htmlspecialchars($news['short_story']); ?>">
    </head>
<body>

<div class="news-container">
    <div class="news-header" style="background-image: url('<?= htmlspecialchars($news['image']); ?>');">
        <div class="header-overlay">
            <h1><?= htmlspecialchars($news['title']); ?></h1>
            <p class="short-desc"><?= htmlspecialchars($news['short_story']); ?></p>
        </div>
    </div>

    <div class="news-content-wrapper">
        <article class="news-body">
            <?= $news['full_story']; // Nota: Aquí permitimos HTML del editor del Staff ?>
        </article>

        <aside class="news-sidebar">
            <div class="author-card">
                <div class="avatar-img">
                    <img src="https://www.habbo.es/habbo-imaging/avatarimage?figure=<?= $news['look']; ?>&direction=2&head_direction=2&gesture=sml&size=l" alt="<?= $news['username']; ?>">
                </div>
                <div class="author-info">
                    <span class="written-by">Escrito por:</span>
                    <span class="author-name"><?= htmlspecialchars($news['username']); ?></span>
                    <span class="publish-date"><?= $fecha; ?></span>
                </div>
            </div>
        </aside>
    </div>
</div>

</body>
</html>