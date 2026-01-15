<?php
require_once 'db_pdo.php'; // แก้จาก db_connect_pdo.php

try {
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        sex VARCHAR(10) NOT NULL,
        phone VARCHAR(20),
        email VARCHAR(100),
        birthday DATE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;";

    $pdo->exec($sql);
    echo "<h1>✅ สร้างตาราง 'users' สำเร็จแล้ว!</h1>";
    echo "<p>ไปที่หน้า <a href='show_user_pdo.php'>show_user_pdo.php</a> เพื่อเริ่มใช้งาน</p>";
} catch (PDOException $e) {
    echo "<h1>❌ เกิดข้อผิดพลาด</h1>" . $e->getMessage();
}
?>