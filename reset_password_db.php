<?php
session_start();
include('connect.php');

if (isset($_POST['reset_password']) && isset($_SESSION['can_reset'])) {
    $pass1 = $_POST['new_password'];
    $pass2 = $_POST['confirm_new_password'];
    $email = $_SESSION['otp_email'];

    // 1. เช็คว่ารหัสผ่านใหม่ทั้ง 2 ช่องตรงกันไหม
    if ($pass1 !== $pass2) {
        echo "<script>alert('รหัสผ่านทั้งสองช่องไม่ตรงกัน'); window.history.back();</script>";
        exit();
    }

    // 2. ดึงรหัสผ่านเก่าจากฐานข้อมูลมาตรวจสอบ
    $check_query = "SELECT Password FROM customer WHERE Email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $check_query);
    $row = mysqli_fetch_assoc($result);
    $current_password_in_db = $row['Password'];

    // ตรวจสอบว่ารหัสใหม่ ซ้ำกับอันเก่าไหม?
    // กรณีที่ 1: เช็คแบบ Hash (สำหรับ User ปกติ)
    // กรณีที่ 2: เช็คแบบ Plain Text (เผื่อบาง ID ใน DB คุณยังเป็นรหัสธรรมดา เช่น 123456)
    if (password_verify($pass1, $current_password_in_db) || $pass1 === $current_password_in_db) {
        echo "<script>
            alert('รหัสผ่านใหม่ต้องไม่ซ้ำกับรหัสผ่านเดิม กรุณาตั้งรหัสผ่านใหม่'); 
            window.history.back();
        </script>";
        exit();
    }

    // 3. ถ้าไม่ซ้ำ ก็ทำการเข้ารหัสและอัปเดตตามปกติ
    $hashed_password = password_hash($pass1, PASSWORD_DEFAULT);

    $sql = "UPDATE customer SET Password = '$hashed_password' WHERE Email = '$email'";

    if (mysqli_query($conn, $sql)) {
        // ล้าง Session
        session_destroy();
        echo "<script>alert('เปลี่ยนรหัสผ่านสำเร็จ! กรุณาเข้าสู่ระบบด้วยรหัสผ่านใหม่'); window.location.href='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header('location: forgot_password.php');
}
