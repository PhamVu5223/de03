<?php
require __DIR__ . '/db.php';

try {
    $pdo = connectDb();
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
  <h1>Danh sách user</h1>
  <table border="1" cellpadding="6">
    <tr><th>ID</th><th>Name</th></tr>
    <?php foreach ($users as $u): ?>
    <tr><td><?= $u['id'] ?></td><td><?= htmlspecialchars($u['name']) ?></td></tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
