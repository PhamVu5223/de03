<?php
// Mặc định dùng MySQL của WAMP (root, không mật khẩu).
// Khi chạy bằng Docker hoặc trên cloud thì lấy thông tin từ biến môi trường.
function env(string $key, string $default): string
{
    $value = getenv($key);
    return $value === false ? $default : $value;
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
    // MySQL trên cloud bắt buộc SSL: đặt DB_SSL=true
    if (env('DB_SSL', 'false') === 'true') {
        $options[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt';
    }

    $pdo = new PDO($dsn, env('DB_USER', 'root'), env('DB_PASS', ''), $options);
    $pdo->exec('CREATE TABLE IF NOT EXISTS `user` (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL
    ) DEFAULT CHARSET = utf8mb4');
    return $pdo;
}
