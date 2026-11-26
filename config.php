<?php
declare(strict_types=1);
session_start();

const DB_HOST = 'localhost';
const DB_NAME = 'mykas_db';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function rupiah($n): string { return 'Rp'.number_format((float)$n, 0, ',', '.'); }
function redirect(string $url): never { header("Location: $url"); exit; }
function csrf(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_token(): string { return csrf(); }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Sesi tidak valid. Muat ulang halaman.');
    }
}
function logged_in(): bool { return !empty($_SESSION['user_id']); }
function require_login(): void { if (!logged_in()) redirect('login.php'); }
function setting(string $key, string $default=''): string {
    $q = db()->prepare('SELECT value FROM settings WHERE `key`=?');
    $q->execute([$key]); return (string)($q->fetchColumn() ?: $default);
}