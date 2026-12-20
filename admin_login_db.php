<?php
session_start();
require_once 'connect.php';

if (isset($_POST['login_admin'])) {
    $email = mysqli_real_escape_string($conn, $_POST['Email']);
    $password = mysqli_real_escape_string($conn, $_POST['Password']);

    // เช็คในตาราง admin
    $query = "SELECT * FROM admin WHERE Email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        
        // ⚠️ เพื่อความง่าย: ถ้าใน DB คุณไม่ได้ Hash รหัสไว้ (เช่นพิมพ์ 123456 ลงไปโต้งๆ)
        // ให้ใช้บรรทัดนี้: if ($password == $row['Password']) { 
        
        // แต่ถ้าใช้ Hash ตามมาตรฐาน (แนะนำ):
        if (password_verify($password, $row['Password']) || $password == $row['Password']) {
            
            // สร้าง Session แยกสำหรับ Admin (เพื่อไม่ให้ตีกับ User)
            $_SESSION['admin_id'] = $row['Admin_ID'];
            $_SESSION['admin_name'] = $row['Name'];
            $_SESSION['is_admin'] = true; // ตัวเช็คสิทธิ์
            
            echo "<script>alert('ยินดีต้อนรับ Admin!'); window.location='admin_index.php';</script>";
        } else {
            echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('ไม่พบอีเมล Admin นี้'); window.history.back();</script>";
    }
}
?>