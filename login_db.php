<?php
session_start();
require_once 'connect.php'; 

if (isset($_POST['login_user'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['Email']));
    $password = mysqli_real_escape_string($conn, $_POST['Password']);

    $query = "SELECT * FROM customer WHERE Email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['Password']) || $password == $user['Password']) {
            
            $_SESSION['customer_id'] = $user['Customer_ID'];
            $_SESSION['customer_name'] = $user['Name'];
            
            // ✅ เพิ่มบรรทัดนี้: เก็บอีเมลลง Session
            $_SESSION['customer_email'] = $user['Email']; 
            
            header("location: index.php");
            exit(); 
        } else {
            echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('ไม่พบอีเมลนี้ในระบบ'); window.history.back();</script>";
    }
}
?>