<?php
declare(strict_types=1);
final class Database {
    private static ?PDO $pdo = null;
    public static function init(array $cfg): void {
        $h = $cfg['host'] ?? '';
        $n = $cfg['name'] ?? '';
        $u = $cfg['user'] ?? '';
        $p = $cfg['pass'] ?? '';
        if ($h === '' || $n === '' || $u === '') { http_response_code(500); exit; }
        $dsn = 'mysql:host=' . $h . ';dbname=' . $n . ';charset=utf8mb4';
        self::$pdo = new PDO($dsn, $u, $p, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    public static function query(string $sql, array $params = []): PDOStatement {
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    public static function exec(string $sql, array $params = []): void {
        self::query($sql, $params);
    }
    public static function lastInsertId(): string { return self::$pdo->lastInsertId(); }
}
?>