<?php

    header("Content-Type: application/javascript");
    require dirname(__DIR__, 2) . '/inc/core.php';

?>
(function() {
    let checkCount = 0;
    
    const blockMe = () => {
        fetch('<?= $config['api']; ?>/user/rate').then(() => {
            window.location.reload();
        });
    };

    const detector = function() {
        const start = new Date();
        debugger; 
        const end = new Date();
        
        if (end - start > 100) {
            blockMe();
        }
    };

    setInterval(detector, 1000);

    window.addEventListener('resize', () => {
        if (window.outerWidth - window.innerWidth > 160 || window.outerHeight - window.innerHeight > 160) {
            blockMe();
        }
    });
})();