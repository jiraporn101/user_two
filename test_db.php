<?php
$host = "localhost";
$dbname = "it67040233101";
$user = "it67040233101";
$pass = "S9Y0Z6Z2";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    echo "เชื่อมต่อสำเร็จแล้ว!";
} catch (PDOException $e) {
    echo "ยังเชื่อมไม่ได้ เพราะ: " . $e->getMessage();
}
?>