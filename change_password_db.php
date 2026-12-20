<?php
session_start();
require_once 'connect.php';

// ถ้าไม่ได้กดปุ่ม หรือไม่ได้ผ่านการยืนยันรหัสเก่ามา ให้เตะกลับ
if (!isset($_POST['change_pwd']) || !isset($_SESSION['can_change_password'])) {
    header("location: edit_profile.php");
    exit();
}

$id = $_SESSION['customer_id'];
$new_pwd = $_POST['new_password'];
$confirm_pwd = $_POST['confirm_password'];

// 1. ดึงรหัสผ่านปัจจุบันจากฐานข้อมูลมาตรวจสอบก่อน
$sql_check = "SELECT Password FROM customer WHERE Customer_ID = '$id'";
$result_check = mysqli_query($conn, $sql_check);
$row_check = mysqli_fetch_assoc($result_check);
$db_password = $row_check['Password'];

// 2. เช็คว่า "รหัสผ่านใหม่" ซ้ำกับ "รหัสผ่านเดิม" หรือไม่ ?
if (password_verify($new_pwd, $db_password) || $new_pwd === $db_password) {
    echo "<script>
        alert('ไม่สามารถเปลี่ยนรหัสผ่านได้: รหัสผ่านใหม่ต้องไม่ซ้ำกับรหัสผ่านปัจจุบัน!'); 
        window.history.back();
    </script>";
    exit(); // หยุดการทำงานทันที
}

// 3. เช็ครหัสใหม่ และ การยืนยันรหัสใหม่ ว่าพิมพ์ตรงกันไหม
if ($new_pwd === $confirm_pwd) {

    // เข้ารหัสผ่านใหม่เพื่อความปลอดภัย
    $hashed_password = password_hash($new_pwd, PASSWORD_DEFAULT);

    // อัปเดตลงฐานข้อมูล
    $update_sql = "UPDATE customer SET Password = '$hashed_password' WHERE Customer_ID = '$id'";

    if (mysqli_query($conn, $update_sql)) {
        // เมื่อเปลี่ยนรหัสสำเร็จ ให้ลบสิทธิ์การเข้าถึงหน้านี้ทิ้ง ป้องกันคนกด Back กลับมา
        unset($_SESSION['can_change_password']);

        echo "<script>
            alert('เปลี่ยนรหัสผ่านสำเร็จ!');
            window.location.href = 'edit_profile.php';
        </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "<script>alert('รหัสผ่านใหม่และการยืนยันไม่ตรงกัน'); window.history.back();</script>";
}
