<?php
function redirect($url) {
    header("Location: " . $url);
    exit;
}

function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    // تنظيف المخرجات لمنع ثغرات XSS
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function formatDate($date) {
    return date('Y-m-d', strtotime($date));
}

function formatTime($time) {
    return date('H:i', strtotime($time));
}