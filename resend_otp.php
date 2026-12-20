<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

// เช็คว่ามีอีเมลใน Session ไหม (กันคนกดเล่น)
if (isset($_SESSION['otp_email'])) {
    $email = $_SESSION['otp_email'];

    // 1. สร้าง OTP ใหม่ และอัปเดตเวลาหมดอายุ
    $otp = rand(100000, 999999);
    $_SESSION['otp_code'] = $otp;
    $_SESSION['otp_expiry'] = time() + (5 * 60); // เริ่มนับ 5 นาทีใหม่

    // 2. ส่งอีเมล (Logic เดิม)
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_email@gmail.com'; // <--- แก้ตรงนี้
        $mail->Password   = 'your_app_password';  // <--- แก้รหัสผ่านแอปตรงนี้
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('your_email@gmail.com', 'Book Club Support'); // <--- แก้ตรงนี้
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'ส่งรหัส OTP อีกครั้ง - Book Club';
        $mail->Body    = "
            <div style='font-family: sans-serif; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                <h2 style='color: #557251;'>รหัส OTP ใหม่ของคุณ</h2>
                <h1 style='background: #fdfbf7; padding: 10px; text-align: center; letter-spacing: 5px; color: #333;'>$otp</h1>
                <p style='color: red; font-size: 12px;'>*รหัสนี้มีอายุการใช้งาน 5 นาที</p>
            </div>
        ";

        $mail->send();
        $_SESSION['success'] = "ส่งรหัส OTP ใหม่ไปที่ <b>$email</b> แล้ว";
    } catch (Exception $e) {
        $_SESSION['error'] = "ส่งอีเมลไม่สำเร็จ: {$mail->ErrorInfo}";
    }
} else {
    $_SESSION['error'] = "ไม่พบข้อมูล กรุณาเริ่มทำรายการใหม่";
    header('location: forgot_password.php');
    exit();
}

// ส่งกลับไปหน้ากรอกรหัส
header('location: verify_otp.php');
