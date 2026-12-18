<?php
require __DIR__ . '/db.php';

try {
    $pdo = connectDb();

    // Thêm user khi bấm nút "Thêm"
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        if (!preg_match('/^.{1,100}$/u', $name)) {
            http_response_code(400);
            exit('Tên không hợp lệ');
        }
        $stmt = $pdo->prepare('INSERT INTO `user` (name) VALUES (?)');
        $stmt->execute([$name]);
        header('Location: index.php');
        exit;
    }

    $users = $pdo->query('SELECT id, name FROM `user` ORDER BY id')->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Không kết nối được database');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>de03 - Users</title>
</head>
<body>
  <h1>Ca 2</h1>
  <h1>Danh sách user</h1>
  <form method="post">
    <input name="name" placeholder="Tên" maxlength="100" required>
    <button>Thêm</button>
  </form>
  <table border="1" cellpadding="6">
    <tr><th>ID</th><th>Name</th></tr>
    <?php foreach ($users as $u): ?>
    <tr><td><?= $u['id'] ?></td><td><?= htmlspecialchars($u['name']) ?></td></tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
