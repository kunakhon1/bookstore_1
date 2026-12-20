<?php
session_start();
require_once 'connect.php';

header('Content-Type: application/json');

// เช็คว่ามีการส่งรหัสผ่านเข้ามาหรือไม่
if (!isset($_SESSION['customer_id']) || !isset($_POST['current_password'])) {
    echo json_encode(['status' => 'error', 'message' => 'ไม่มีสิทธิ์เข้าถึง']);
    exit();
}

$id = $_SESSION['customer_id'];
$current_pwd = $_POST['current_password'];

// ดึงรหัสผ่านเก่าจากฐานข้อมูล
$sql = "SELECT Password FROM customer WHERE Customer_ID = '$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$db_password = $row['Password'];

// ตรวจสอบรหัสผ่าน
if (password_verify($current_pwd, $db_password) || $current_pwd === $db_password) {
    // ถ้าถูกต้อง สร้าง Session อนุญาตให้เปลี่ยนรหัสผ่านได้
    $_SESSION['can_change_password'] = true;
    echo json_encode(['status' => 'success']);
} else {
    // ถ้าผิด
    echo json_encode(['status' => 'error', 'message' => 'รหัสผ่านปัจจุบันไม่ถูกต้อง']);
}
