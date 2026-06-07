<?php

require_once __DIR__ . '/helpers.php';

class Auth {
    public static function login(array $user) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'role' => $user['role'],
            'first_login' => $user['first_login'] ?? 0,
            'avatar' => $user['avatar'] ?? null   // <-- إضافة الصورة إلى الجلسة
        ];
        // تجديد معرّف الجلسة للحماية من ثغرات Session Fixation
        session_regenerate_id(true);
    }

    public static function logout() {
        session_unset();
        session_destroy();
        redirect('?page=auth&action=login');
    }

    public static function check(): bool {
        return isset($_SESSION['user']);
    }

    public static function currentUser(): ?array {
        return $_SESSION['user'] ?? null;
    }

    public static function role(): string {
        return $_SESSION['user']['role'] ?? '';
    }

    public static function requireRole(string ...$roles) {
        if (!self::check()) {
            redirect('?page=auth&action=login');
        }
        if (!in_array(self::role(), $roles)) {
            redirect('?page=errors&action=403');
        }
    }
}