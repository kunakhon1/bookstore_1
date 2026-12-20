<?php
session_start();
// ป้องกันการเข้าหน้านี้โดยไม่ผ่าน OTP
if (!isset($_SESSION['can_reset'])) {
    header('location: forgot_password.php');
    exit();
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ตั้งรหัสผ่านใหม่ - BookStation</title>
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
    <div class="w-full max-w-md bg-white p-10 rounded-2xl shadow-lg border border-gray-100">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900">ตั้งรหัสผ่านใหม่</h2>
            <p class="text-sm text-gray-600 mt-2">สำหรับบัญชี: <?php echo $_SESSION['otp_email']; ?></p>
        </div>

        <form action="reset_password_db.php" method="POST" class="space-y-5">

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">รหัสผ่านใหม่</label>
                <div class="relative">
                    <input id="new_password" name="new_password" type="password" placeholder="รหัสผ่านใหม่ (ขั้นต่ำ 6 ตัว)" minlength="6" required
                        class="block w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-[#557251] focus:ring-1 focus:ring-[#557251] pr-10">

                    <button type="button" onclick="togglePassword('new_password', 'icon-new')" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 focus:outline-none" tabindex="-1">
                        <svg id="icon-new" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">ยืนยันรหัสผ่านใหม่</label>
                <div class="relative">
                    <input id="confirm_new_password" name="confirm_new_password" type="password" placeholder="ยืนยันรหัสผ่านใหม่" minlength="6" required
                        class="block w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-[#557251] focus:ring-1 focus:ring-[#557251] pr-10">

                    <button type="button" onclick="togglePassword('confirm_new_password', 'icon-confirm')" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 focus:outline-none" tabindex="-1">
                        <svg id="icon-confirm" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" name="reset_password" class="w-full py-3 rounded-lg font-bold text-white bg-[#557251] hover:bg-[#445b41] transition transform active:scale-95">
                ยืนยันการเปลี่ยนรหัสผ่าน
            </button>
        </form>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === "password") {
                input.type = "text";
                // เปลี่ยนเป็น Icon ตาเปิด (Show)
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />';
            } else {
                input.type = "password";
                // เปลี่ยนเป็น Icon ตาปิด (Hide)
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
            }
        }
    </script>

</body>

</html>