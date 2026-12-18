<?php
// Thứ tự lấy cấu hình:
// 1. Biến môi trường (Docker)
// 2. File config.php (InfinityFree, do GitHub Actions tạo ra khi deploy)
// 3. Giá trị mặc định (WAMP: root, không mật khẩu)
function env(string $key, string $default): string
{
    static $config = null;
    if ($config === null) {
        $file = __DIR__ . '/config.php';
        $config = is_file($file) ? require $file : [];
    }
    $value = getenv($key);
    return $value !== false ? $value : ($config[$key] ?? $default);
}

function connectDb(): PDO
{
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        env('DB_HOST', '127.0.0.1'),
        env('DB_PORT', '3306'),
        env('DB_NAME', 'de03')
    );
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $pdo = new PDO($dsn, env('DB_USER', 'root'), env('DB_PASS', ''), $options);
    $pdo->exec('CREATE TABLE IF NOT EXISTS `user` (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL
    ) DEFAULT CHARSET = utf8mb4');
    return $pdo;
}
