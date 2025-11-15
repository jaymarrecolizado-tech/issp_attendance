<?php
declare(strict_types=1);
ini_set('session.use_strict_mode', '1');
session_start();
if (file_exists(__DIR__ . '/../vendor/autoload.php')) { require __DIR__ . '/../vendor/autoload.php'; }
require __DIR__ . '/Database.php';
require __DIR__ . '/Auth.php';
function env(string $key): string { $v = getenv($key); return $v !== false ? $v : ''; }
$cfg = [
    'host' => env('DB_HOST'),
    'name' => env('DB_NAME'),
    'user' => env('DB_USER'),
    'pass' => env('DB_PASS'),
];
if ($cfg['host'] === '' || $cfg['name'] === '' || $cfg['user'] === '') {
    if (file_exists(__DIR__ . '/../config/app.php')) {
        $app = require __DIR__ . '/../config/app.php';
        $db = $app['db'] ?? [];
        $cfg = [
            'host' => (string)($db['host'] ?? ''),
            'name' => (string)($db['name'] ?? ''),
            'user' => (string)($db['user'] ?? ''),
            'pass' => (string)($db['pass'] ?? ''),
        ];
        $mail = $app['mail'] ?? [];
        if (!isset($_ENV['MAIL_ENABLED'])) { putenv('MAIL_ENABLED=' . ((($mail['enabled'] ?? false) ? '1' : '0'))); }
        if (!isset($_ENV['MAIL_FROM'])) { putenv('MAIL_FROM=' . (string)($mail['from'] ?? '')); }
    }
}
Database::init($cfg);
function csrf_token(): string { if (!isset($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); } return $_SESSION['csrf']; }
function csrf_check(string $token): bool { return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token); }
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function base_url(): string {
    $script = (string)($_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $script = str_replace('\\', '/', $script);
    $dir = rtrim(dirname($script), '/');
    return ($dir === '' || $dir === '/') ? '/index.php' : $dir . '/index.php';
}
function route_url(?string $route = null): string {
    $u = base_url();
    return $route ? ($u . '?route=' . $route) : $u;
}
function redirect_route(string $route): void { header('Location: ' . route_url($route)); exit; }
function redirect_home(): void { header('Location: ' . route_url()); exit; }
function render(string $view, array $data = []): void { $baseUrl = base_url(); extract($data); require __DIR__ . '/../templates/layout.php'; }
function throttle(string $key, int $limit, int $window): bool {
    $now = time();
    if (!isset($_SESSION['throttle'])) { $_SESSION['throttle'] = []; }
    $list = $_SESSION['throttle'][$key] ?? [];
    $list = array_filter($list, fn($t) => ($now - $t) < $window);
    if (count($list) >= $limit) { return false; }
    $list[] = $now;
    $_SESSION['throttle'][$key] = $list;
    return true;
}
try {
    Database::query('SELECT 1 FROM users LIMIT 1');
} catch (Throwable $e) {
    $schemaFile = __DIR__ . '/../database/schema.sql';
    if (file_exists($schemaFile)) {
        $sql = file_get_contents($schemaFile);
        if ($sql !== false) {
            $parts = array_filter(array_map('trim', explode(';', $sql)));
            foreach ($parts as $s) { if ($s !== '') { Database::exec($s); } }
        }
    }
}
function captcha_question(): string {
    $a = random_int(1, 9);
    $b = random_int(1, 9);
    $_SESSION['captcha_answer'] = (string)($a + $b);
    return $a . ' + ' . $b;
}
function captcha_check(string $answer): bool {
    return isset($_SESSION['captcha_answer']) && hash_equals($_SESSION['captcha_answer'], trim($answer));
}
function send_mail(string $to, string $subject, string $html): void {
    $enabled = env('MAIL_ENABLED');
    $from = env('MAIL_FROM');
    if ($enabled !== '1' || $from === '') { return; }
    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=UTF-8';
    $headers[] = 'From: ' . $from;
    @mail($to, $subject, $html, implode("\r\n", $headers));
}
?>