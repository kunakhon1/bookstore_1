<?php
session_start();
// คำนวณเวลาที่เหลือ (วินาที)
$time_left = 0;
if (isset($_SESSION['otp_expiry'])) {
    $time_left = $_SESSION['otp_expiry'] - time();
    // ถ้าเวลาติดลบ ให้เป็น 0
    if ($time_left < 0) $time_left = 0;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>ยืนยัน OTP - BookStation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="./img/logo4.png">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
</head>

<body class="bg-[#fdfbf7] min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white p-10 rounded-2xl shadow-lg border border-gray-100 text-center">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">ยืนยันรหัส OTP</h2>
        <p class="text-sm text-gray-600 mb-6">กรอกรหัส 6 หลักที่ส่งไปยังอีเมลของคุณ</p>

        <div class="mb-6">
            <span class="text-xs text-gray-500">รหัสจะหมดอายุใน</span>
            <div id="countdown" class="text-2xl font-bold text-[#557251] tracking-wider mt-1">05:00</div>
        </div>

        <?php if (isset($_SESSION['success'])) : ?>
            <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-100 text-[#557251] text-sm">
                <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif ?>

        <?php if (isset($_SESSION['error'])) : ?>
            <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm"><?php echo $_SESSION['error'];
                                                                                unset($_SESSION['error']); ?></div>
        <?php endif ?>

        <form action="verify_otp_db.php" method="POST" class="space-y-6">
            <input type="text" name="otp_code" maxlength="6" required placeholder="XXXXXX"
                class="block w-full text-center text-3xl tracking-[1rem] font-bold rounded-lg border border-gray-300 py-3 outline-none focus:border-[#557251] focus:ring-1 focus:ring-[#557251]">

            <button type="submit" id="submitBtn" name="verify_otp" class="w-full py-3 rounded-lg font-bold text-white bg-[#557251] hover:bg-[#445b41] transition">ตรวจสอบรหัส</button>
        </form>

        <div class="mt-6 text-sm text-gray-500">
            ยังไม่ได้รับรหัส?
            <a href="resend_otp.php" class="font-bold text-[#557251] hover:underline ml-1">ขอรหัสใหม่ (Resend)</a>
        </div>
    </div>

    <script>
        // รับค่าเวลาที่เหลือจาก PHP (หน่วยวินาที)
        let timeLeft = <?php echo $time_left; ?>;
        const countdownEl = document.getElementById('countdown');
        const submitBtn = document.getElementById('submitBtn');

        function updateCountdown() {
            if (timeLeft <= 0) {
                countdownEl.innerHTML = "หมดเวลา";
                countdownEl.classList.add("text-red-500");
                // หมดเวลาอาจจะปิดปุ่มกดก็ได้ (Optional)
                // submitBtn.disabled = true;
                // submitBtn.classList.add("opacity-50", "cursor-not-allowed");
                return;
            }

            const minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;

            // เติมเลข 0 ข้างหน้าถ้าต่ำกว่า 10 (เช่น 09, 05)
            seconds = seconds < 10 ? '0' + seconds : seconds;
            minutesString = minutes < 10 ? '0' + minutes : minutes;

            countdownEl.innerHTML = `${minutesString}:${seconds}`;
            timeLeft--;
        }

        // เรียกฟังก์ชันทุกๆ 1 วินาที (1000 ms)
        setInterval(updateCountdown, 1000);

        // เรียกครั้งแรกทันทีไม่ต้องรอ 1 วิ
        updateCountdown();
    </script>
</body>

</html>