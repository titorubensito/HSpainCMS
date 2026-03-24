<?php

    $config = [
        "site" => [
            "name"          => "HSpain",
            "url"           => "http://localhost",
            "swf"           => "https://swf.hlat.me",
            "avatar"        => "https://imager.hlat.me",
            "version"       => "1.0.3",
            "desc"          => "¡Créditos gratis, VIP y muchos eventos divertidos!",
            "logo"          => "https://i.imgur.com/bSgrFNA.png",
            "rate_limit"    => [5, 5]
        ],
        "modules" => [
            "reset-password" => true,
            "login" => false,
            "login_staff" => true,
            "register" => true,
            "logout" => true,
            "maintenance" => true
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
            "host"    => "51.38.221.167",
            "user"    => "root",
            "pass"    => 'XhJF-$Cz[74KTchm',
            "name"    => "hspain",
            "charset" => "utf8mb4"
        ],
        "social" => [
            "discord" => "https://discord.gg/hspain-2025-mantenimiento-750177162442834009"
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
    $config['client'] = [
        "hof_furni" => $config['site']['swf'] . '/dcr/hof_furni/icons', // dcr/hof_furni/icons/CF_50_goldbar_icon.png
        "badges"    => $config['site']['swf'] . '/c_images/album1584',
        "diamonds"  => $config['site']['swf'] . '/images/wallet/5.png',
        "credits"   => $config['site']['swf'] . '/images/wallet/-1.png',
        "duckets"   => $config['site']['swf'] . '/images/wallet/0.png',
    ];

    if (!date_default_timezone_set($config['timezone'])) {
        date_default_timezone_set('UTC');
    }

    $localeSet = setlocale(
        LC_MONETARY,
        'es_ES.UTF-8',
        'es_ES.utf8',
        'es_ES',
        'Spanish_Spain.1252'
    );

    if ($localeSet === false) {
        setlocale(LC_MONETARY, 'C');
    }

?>