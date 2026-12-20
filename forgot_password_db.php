<?php
session_start();
include('connect.php');

// เรียกใช้ PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// โหลดไฟล์ PHPMailer (ตรวจสอบ path ให้ถูกว่าโฟลเดอร์ชื่อ PHPMailer จริงไหม)
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

if (isset($_POST['forgot_password'])) {
    $email = mysqli_real_escape_string($conn, $_POST['Email']);

    if (empty($email)) {
        $_SESSION['error'] = "กรุณากรอกอีเมล";
        header('location: forgot_password.php');
        exit();
    }

    // เช็คว่ามีอีเมลในระบบไหม (ตาราง customer)
    $query = "SELECT * FROM customer WHERE Email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        // 1. สร้าง OTP
        $otp = rand(100000, 999999);
        $_SESSION['otp_code'] = $otp;
        $_SESSION['otp_email'] = $email;
        $_SESSION['otp_expiry'] = time() + (5 * 60); // 5 นาที

        // 2. ตั้งค่าการส่งอีเมล
        $mail = new PHPMailer(true);

        try {
            // ตั้งค่า Server
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'your_email@gmail.com'; // <--- ใส่ Gmail ของคุณที่นี่
            $mail->Password   = 'your_app_password';  // <--- ใส่รหัส App Password 16 หลักที่ได้จากข้อ 2 (ห้ามใช้รหัสผ่านปกติ)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8'; // ให้รองรับภาษาไทย

            // ผู้ส่งและผู้รับ
            $mail->setFrom('your_email@gmail.com', 'Book Club Support'); // <--- แก้เป็นเมลของคุณและชื่อร้าน
            $mail->addAddress($email); // ส่งไปที่อีเมลของผู้ใช้

            // เนื้อหาอีเมล
            $mail->isHTML(true);
            $mail->Subject = 'รหัส OTP สำหรับรีเซ็ตรหัสผ่าน - Book Club';
            $mail->Body    = "
                <div style='font-family: sans-serif; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                    <h2 style='color: #557251;'>รหัส OTP ของคุณ</h2>
                    <p>กรุณานำรหัสนี้ไปกรอกในหน้าเว็บไซต์เพื่อตั้งค่ารหัสผ่านใหม่:</p>
                    <h1 style='background: #fdfbf7; padding: 10px; text-align: center; letter-spacing: 5px; color: #333;'>$otp</h1>
                    <p style='color: red; font-size: 12px;'>*รหัสนี้มีอายุการใช้งาน 5 นาที</p>
                </div>
            ";
            $mail->AltBody = "รหัส OTP ของคุณคือ: $otp"; // สำหรับ Mail Client ที่ไม่รองรับ HTML

            $mail->send();

            // ส่งสำเร็จ -> ไปหน้ากรอก OTP
            $_SESSION['success'] = "ส่งรหัส OTP ไปที่อีเมล <b>$email</b> เรียบร้อยแล้ว";
            header('location: verify_otp.php');
        } catch (Exception $e) {
            $_SESSION['error'] = "ส่งอีเมลไม่สำเร็จ: {$mail->ErrorInfo}";
            header('location: forgot_password.php');
        }
    } else {
        $_SESSION['error'] = "ไม่พบอีเมลนี้ในระบบสมาชิก";
        header('location: forgot_password.php');
    }
} else {
    header('location: forgot_password.php');
}
