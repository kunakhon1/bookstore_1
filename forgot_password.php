<?php session_start(); ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ลืมรหัสผ่าน - BookStation</title>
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
    <div class="relative w-full max-w-md bg-white p-10 rounded-2xl shadow-lg border border-gray-100">
        <div class="absolute top-5 left-6">
            <a href="index.php" class="flex items-center text-xs font-medium text-gray-400 hover:text-[#557251] transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                กลับสู่หน้าหลัก
            </a>
        </div>

        <div class="text-center mb-8 mt-4">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-100 text-[#557251] mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">ลืมรหัสผ่าน?</h2>
            <p class="mt-2 text-sm text-gray-600">กรอกอีเมลสมาชิกของคุณเพื่อรับรหัส OTP</p>
        </div>

        <?php if (isset($_SESSION['error'])) : ?>
            <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm text-center"><?php echo $_SESSION['error'];
                                                                                            unset($_SESSION['error']); ?></div>
        <?php endif ?>

        <form action="forgot_password_db.php" method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">อีเมล</label>
                <input name="Email" type="email" required class="block w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-[#557251] focus:ring-1 focus:ring-[#557251]" placeholder="name@example.com">
            </div>
            <button type="submit" name="forgot_password" class="w-full py-3 rounded-lg font-bold text-white bg-[#557251] hover:bg-[#445b41] transition transform active:scale-95">ส่งรหัส OTP</button>
        </form>
    </div>
</body>

</html>