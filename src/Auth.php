<?php
declare(strict_types=1);
final class Auth {
    public static function login(string $email, string $password): bool {
        $user = Database::query('SELECT * FROM users WHERE email=? LIMIT 1', [$email])->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user'] = ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
            return true;
        }
        return false;
    }
    public static function logout(): void { unset($_SESSION['user']); }
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function requireRole(string $role): void {
        $u = self::user();
        if (!$u || $u['role'] !== $role) { http_response_code(302); header('Location: /index.php?route=login'); exit; }
    }
}
?>