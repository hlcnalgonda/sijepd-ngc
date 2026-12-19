<?php
require_once __DIR__ . '/config.php';

function get_site_settings(mysqli $conn): array {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $cache = [];
    $sql = "SELECT setting_key, setting_value FROM site_settings";
    $res = $conn->query($sql);
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $cache[$row['setting_key']] = $row['setting_value'] ?? '';
        }
        $res->free();
    }
    return $cache;
}

function setting(mysqli $conn, string $key, string $default = ''): string {
    $all = get_site_settings($conn);
    return $all[$key] ?? $default;
}