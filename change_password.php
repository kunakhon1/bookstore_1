<?php
session_start();
require_once 'connect.php';
// ตรวจสอบว่าล็อกอิน และผ่านการใส่รหัสเก่ามาจาก Pop-up หรือยัง
if (!isset($_SESSION['customer_id']) || !isset($_SESSION['can_change_password'])) {
    header("location: edit_profile.php");
    exit();
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>เปลี่ยนรหัสผ่าน - BookStation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php require_once 'header.php'; ?>
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <main class="flex-grow mx-auto max-w-md px-4 py-10 w-full">
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
            <div class="flex items-center justify-between mb-6 border-b pb-4">
                <h1 class="text-2xl font-bold text-gray-900">เปลี่ยนรหัสผ่าน</h1>
                <a href="edit_profile.php" class="text-sm text-gray-400 hover:text-[#557251] transition flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    ยกเลิก
                </a>
            </div>

            <form action="change_password_db.php" method="POST" class="space-y-5">

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">รหัสผ่านใหม่ (ขั้นต่ำ 6 ตัว)</label>
                    <div class="relative mb-4">
                        <input type="password" id="new_password" name="new_password" minlength="6" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#557251] focus:border-[#557251] outline-none pr-10">
                        <button type="button" onclick="togglePassword('new_password', 'icon-new')" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 focus:outline-none" tabindex="-1">
                            <svg id="icon-new" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>

                    <label class="block text-sm font-bold text-gray-700 mb-1">ยืนยันรหัสผ่านใหม่</label>
                    <div class="relative">
                        <input type="password" id="confirm_password" name="confirm_password" minlength="6" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#557251] focus:border-[#557251] outline-none pr-10">
                        <button type="button" onclick="togglePassword('confirm_password', 'icon-con')" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 focus:outline-none" tabindex="-1">
                            <svg id="icon-con" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" name="change_pwd" class="w-full bg-[#557251] text-white py-3 rounded-lg font-bold hover:bg-[#445b41] transition shadow-md">
                        บันทึกรหัสผ่านใหม่
                    </button>
                </div>
            </form>
        </div>
    </main>

    <?php require_once 'footer.php'; ?>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === "password") {
                input.type = "text";
                // เปลี่ยนเป็นตาเปิด (เห็นรหัส)
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
            } else {
                input.type = "password";
                // เปลี่ยนเป็นตาปิด (ซ่อนรหัส)
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
            }
        }
    </script>
</body>

</html>