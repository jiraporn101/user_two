<?php
include 'db_pdo.php';

// รับค่า ID จาก URL (สำหรับกรณีแก้ไข)
$id = isset($_GET['id']) ? $_GET['id'] : '';
$name = $sex = $phone = $email = $birthday = "";

// 1. โหลดข้อมูลมาแสดงในฟอร์มตอนกด "แก้ไข"
if ($id != '') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $name = $row['name'];
        $sex = $row['sex'];
        $phone = $row['phone'];
        $email = $row['email'];
        $birthday = $row['birthday'];
    }
}

// 2. ส่วนประมวลผลเมื่อมีการกดปุ่ม "บันทึก" (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_post = $_POST['id'];
    $name_post = $_POST['name'];
    $sex_post = $_POST['sex'];
    $phone_post = $_POST['phone'];
    $email_post = $_POST['email'];
    $birthday_post = $_POST['birthday'];

    try {
        if ($id_post == '') {
            // กรณีเพิ่มข้อมูลใหม่: ID ใน input hidden จะว่างเปล่า
            $stmt = $pdo->prepare("INSERT INTO users (name, sex, phone, email, birthday) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name_post, $sex_post, $phone_post, $email_post, $birthday_post]);
        } else {
            // กรณีอัปเดตข้อมูลเดิม: มี ID ส่งมาจาก input hidden
            $stmt = $pdo->prepare("UPDATE users SET name=?, sex=?, phone=?, email=?, birthday=? WHERE id=?");
            $stmt->execute([$name_post, $sex_post, $phone_post, $email_post, $birthday_post, $id_post]);
        }
        
        // เมื่อสำเร็จ ให้เด้งกลับหน้าหลัก
        header("Location: show_user_pdo.php");
        exit;
    } catch (PDOException $e) {
        die("เกิดข้อผิดพลาดในการบันทึก: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ฟอร์มจัดการข้อมูลผู้ใช้</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<div class="row justify-content-center">
    <div class="col-md-6">
        <form method="post" class="card p-4 shadow">
            <h4 class="mb-3 text-primary"><?= $id=='' ? '➕ เพิ่มข้อมูลผู้ใช้' : '✏ แก้ไขข้อมูลผู้ใช้' ?></h4>

            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

            <div class="mb-3">
                <label class="form-label">ชื่อ-นามสกุล</label>
                <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($name) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label d-block">เพศ</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="sex" value="ชาย" <?= $sex=='ชาย'?'checked':'' ?> required>
                    <label class="form-check-label">ชาย</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="sex" value="หญิง" <?= $sex=='หญิง'?'checked':'' ?>>
                    <label class="form-check-label">หญิง</label>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">เบอร์โทรศัพท์</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">วันเกิด</label>
                <input type="date" name="birthday" class="form-control" value="<?= htmlspecialchars($birthday) ?>">
            </div>

            <div class="d-grid gap-2 d-md-block">
                <button type="submit" class="btn btn-success px-4">💾 บันทึกข้อมูล</button>
                <a href="show_user_pdo.php" class="btn btn-secondary px-4">↩ ยกเลิก</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>