<?php

    $config = [
        "site" => [
            "name"     => "HSpain",
            "url"      => "http://localhost",
            "version"  => "1.0.1",
            "desc"     => "¡Créditos gratis, VIP y muchos eventos divertidos!",
        ],
        "user_defaults" => [
            "real_name" => "HSpainCMS",
            "motto"     => "¡Bienvenido a la comunidad!",
            "look"      => "hr-115-42.hd-195-19.ch-3030-82.lg-275-1408.fa-1201.ca-1804-64",
            "gender"    => "M",
            "rank"      => 1,
            "credits"   => 5000,
            "pixels"    => 1000,
            "points"    => 10,
            "home_room" => 0
        ],
        "db" => [
            "host"    => "localhost",
            "user"    => "root",
            "pass"    => "",
            "name"    => "hspain",
            "charset" => "utf8mb4"
        ],
        "google" => [
            "captcha" => [
                "theme" => "light",
                "public" => "6LfsVxUsAAAAAFk55huBFaWODUejAM5xzc-oG_1W",
                "secret" => "6LfsVxUsAAAAAJxJhDBCsjYwDht46HQ3nIoM9hOc"
            ],
            "tag" => "G-LLLG2BCTX8"
        ],
        "timezone" => "Europe/Madrid"
    ];
    $config['cdn'] = $config['site']['url'] . '/assets';
    $config['api'] = $config['site']['url'] . '/api';

    if (!date_default_timezone_set($config['timezone'])) {
        date_default_timezone_set('UTC');
    }

    setlocale(LC_MONETARY, 'es_ES');

?>