<?php

    define('JSON_PATH', dirname(__DIR__, 1) . '/forms/json/');

    $json = [
        'stats'      => JSON_PATH . 'hotel_stats.json',
        'news'       => JSON_PATH . 'news.json',
        'staff'      => JSON_PATH . 'staff.json',
        'events'     => JSON_PATH . 'last_events.json',
        'credits'    => JSON_PATH . 'credits_ranking.json',
        'respects'   => JSON_PATH . 'respects_ranking.json',
        'rooms'      => JSON_PATH . 'popular_rooms.json',
        'referrals'  => JSON_PATH . 'referrals_ranking.json'
    ];

    function get_json_data($file_path) {
        if (!file_exists($file_path)) return [];
        
        $content = file_get_contents($file_path);
        $data = json_decode($content, true);
        
        return is_array($data) ? $data : [];
    }

?>