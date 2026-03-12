<?php

    if(!isset($_SESSION['id'])){
        header("Location: " . $config['site']['url']);
        exit;
    }

?>