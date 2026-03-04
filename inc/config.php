<?php

    $config = [
        "site" => [
            "name"     => "HSpain",
            "url"      => "https://hspain.es",
            "version"  => "1.0.3",
            "desc"     => "¡Créditos gratis, VIP y muchos eventos divertidos!",
            "logo"     => "https://i.imgur.com/rTH0tcO.png"
        ],
        "modules" => [
            "reset-password" => true,
            "login" => false,
            "login_staff" => true,
            "register" => false,
            "logout" => true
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
            "pass"    => "hspain2026",
            "name"    => "holodb",
            "charset" => "utf8mb4"
        ],
        "google" => [
            "captcha" => [
                "theme" => "light",
                // "public" => "6LfsVxUsAAAAAFk55huBFaWODUejAM5xzc-oG_1W",
                // "secret" => "6LfsVxUsAAAAAJxJhDBCsjYwDht46HQ3nIoM9hOc"
                "public" => null,
                "secret" => null,
            ],
            "tag" => "G-LLLG2BCTX8"
        ],
        "email" => [
            "api" => "re_bD2vRLeK_Fw1HKuRf5s7P9AEfA4FdQ7Pq",
            "noreply" => "resend@hlat.me"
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