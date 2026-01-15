<?php
include 'db_pdo.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("ไม่พบข้อมูลผู้ใช้");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ยืนยันการลบ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<div class="card border-danger shadow">
    <div class="card-header bg-danger text-white">⚠ ยืนยันการลบข้อมูล</div>
    <div class="card-body">
        <p><strong>ชื่อ:</strong> <?= htmlspecialchars($user['name']) ?></p>
        <p><strong>เพศ:</strong> <?= htmlspecialchars($user['sex']) ?></p>
        <p><strong>โทรศัพท์:</strong> <?= htmlspecialchars($user['phone']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>วันเกิด:</strong> <?= htmlspecialchars($user['birthday']) ?></p>

        <a href="delete_user_pdo.php?id=<?= (int)$user['id'] ?>" class="btn btn-danger">ยืนยันการลบ</a>
        <a href="show_user_pdo.php" class="btn btn-secondary">ยกเลิก</a>
    </div>
</div>
</body>
</html>