<?php
session_start();
require_once('connect.php');

if (isset($_POST['register_user'])) {
    // 1. รับค่าและป้องกัน SQL Injection
    $name = mysqli_real_escape_string($conn, $_POST['Name']);
    $surname = mysqli_real_escape_string($conn, $_POST['Surname']);
    $email = mysqli_real_escape_string($conn, $_POST['Email']);
    $tel = mysqli_real_escape_string($conn, $_POST['Tel']);
    $password = mysqli_real_escape_string($conn, $_POST['Password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['Confirm_Password']); // รับค่าจากช่องยืนยัน
    
    // ข้อมูลที่อยู่
    $house_no = mysqli_real_escape_string($conn, $_POST['House_no']);
    $sub_district = mysqli_real_escape_string($conn, $_POST['Sub_district']);
    $district = mysqli_real_escape_string($conn, $_POST['District']);
    $province = mysqli_real_escape_string($conn, $_POST['Province']);
    $postcode = mysqli_real_escape_string($conn, $_POST['Postcode']);

    // --- เริ่มการตรวจสอบเงื่อนไข (Validation) ---

    // 1. เช็คว่าอีเมลซ้ำหรือไม่
    $check_email_query = "SELECT Email FROM customer WHERE Email = '$email' LIMIT 1";
    $check_email_result = mysqli_query($conn, $check_email_query);

    if (mysqli_num_rows($check_email_result) > 0) {
        // ถ้าเจออีเมลซ้ำ
        echo "<script>alert('อีเมลนี้ถูกใช้งานไปแล้ว กรุณาใช้อีเมลอื่น'); window.history.back();</script>";
        exit();
    }

    // 2. เช็คความยาวรหัสผ่าน (ต้องไม่ต่ำกว่า 6 ตัว)
    if (strlen($password) < 6) {
        echo "<script>alert('รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร'); window.history.back();</script>";
        exit();
    }

    // 3. เช็ครหัสผ่าน และ ยืนยันรหัสผ่าน ว่าตรงกันไหม
    if ($password !== $confirm_password) {
        echo "<script>alert('รหัสผ่านและการยืนยันรหัสผ่านไม่ตรงกัน'); window.history.back();</script>";
        exit();
    }

    // --- ถ้าผ่านทุกเงื่อนไข ให้บันทึกลงฐานข้อมูล ---

    // เข้ารหัส Password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO customer (Name, Surname, Email, Tel, Password, House_no, Sub_district, District, Province, Postcode) 
            VALUES ('$name', '$surname', '$email', '$tel', '$hashed_password', '$house_no', '$sub_district', '$district', '$province', '$postcode')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ'); window.location='login.php';</script>";
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>