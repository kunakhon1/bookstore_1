<?php
session_start();

if (isset($_POST['verify_otp'])) {
    $user_otp = $_POST['otp_code'];

    // 1. เช็คว่ามี Session ไหม
    if (!isset($_SESSION['otp_code']) || !isset($_SESSION['otp_expiry'])) {
        $_SESSION['error'] = "เกิดข้อผิดพลาด กรุณาขอรหัสใหม่";
        header('location: forgot_password.php');
        exit();
    }

    // 2. เช็คเวลาหมดอายุ
    if (time() > $_SESSION['otp_expiry']) {
        $_SESSION['error'] = "รหัส OTP หมดอายุแล้ว กรุณาทำรายการใหม่";
        unset($_SESSION['otp_code'], $_SESSION['otp_expiry']);
        header('location: forgot_password.php');
        exit();
    }

    // 3. เช็คความถูกต้อง
    if ($user_otp == $_SESSION['otp_code']) {
        $_SESSION['can_reset'] = true; // ผ่านด่าน OTP แล้ว

        // --- ส่วนที่แก้ไข: แสดง Popup สวยๆ ก่อนเปลี่ยนหน้า ---
?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <link rel="icon" type="image/png" href="./img/logo4.png">
            <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
            <style>
                body {
                    font-family: 'Sarabun', sans-serif;
                    background-color: #fdfbf7;
                    /* สีพื้นหลังเดียวกับเว็บ */
                }
            </style>
        </head>

        <body>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'ยืนยันตัวตนสำเร็จ!',
                    text: 'รหัส OTP ถูกต้อง กำลังพาท่านไปตั้งรหัสผ่านใหม่...',
                    confirmButtonColor: '#557251', // สีเขียวตามธีมเว็บคุณ
                    timer: 2000, // โชว์ 2 วินาทีแล้วไปต่อเอง
                    timerProgressBar: true,
                    showConfirmButton: false
                }).then(() => {
                    // เมื่อ Alert ปิด หรือหมดเวลา ให้ย้ายหน้า
                    window.location.href = 'reset_password.php';
                });
            </script>
        </body>

        </html>
<?php
        exit();
        // ------------------------------------------------

    } else {
        // ถ้ารหัสผิด ให้กลับไปหน้าเดิมพร้อม Error
        $_SESSION['error'] = "รหัส OTP ไม่ถูกต้อง กรุณาลองใหม่";
        header('location: verify_otp.php');
    }
}
?>