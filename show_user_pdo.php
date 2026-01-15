<?php
include 'db_pdo.php';
$stmt = $pdo->prepare("SELECT * FROM users ORDER BY id ASC");
$stmt->execute();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>รายชื่อผู้ใช้</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h5 class="mb-0">ข้อมูลผู้ใช้</h5>
        <a href="form_user_pdo.php" class="btn btn-light btn-sm">➕ เพิ่มข้อมูล</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover text-center">
            <tr class="table-secondary">
                <th>ID</th><th>ชื่อ</th><th>เพศ</th><th>โทรศัพท์</th><th>Email</th><th>วันเกิด</th><th>จัดการ</th>
            </tr>
            <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= (int)$row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['sex']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['birthday']) ?></td>
                <td>
                    <a href="form_user_pdo.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
                    <a href="confirm_delete_pdo.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">ลบ</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>