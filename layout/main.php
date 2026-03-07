<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ucwords($page); ?></title>
    <!-- <link rel="stylesheet" href="/assets/css/style.css"> -->
</head>
<body>


    <?php if (!in_array($page, $no_layout_pages)): ?>
        <header>
            <nav>
                <a href="/">Logo</a>
                <ul>
                    <li><a href="/home">Inicio</a></li>
                    <?php if(isset($_SESSION['id'])): ?>
                        <li><a href="/dashboard">Dashboard</a></li>
                        <li><a href="/user/logout">Salir</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>
    <?php endif; ?>

    <main class="<?php echo in_array($page, $no_layout_pages) ? 'full-width' : 'container'; ?>">
        <?php include $content_view; ?>
    </main>

    <?php if (!in_array($page, $no_layout_pages)): ?>
        <footer>
            <p>&copy; <?php echo date('Y'); ?> Mi Sitio</p>
        </footer>
    <?php endif; ?>

</body>
</html>