<?php
// เช็คว่ามี Cookie 'remember_email' ไหม? ถ้ามีให้เอาค่ามาใส่ตัวแปร
$email_value = isset($_COOKIE['remember_email']) ? $_COOKIE['remember_email'] : '';
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BookStation - Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="./img/logo4.png">
  <style>
    body {
      font-family: 'Sarabun', sans-serif;
    }
  </style>
</head>

<body class="bg-[#fdfbf7] min-h-screen flex items-center justify-center px-4">

  <div class="relative w-full max-w-md bg-white p-10 rounded-2xl shadow-lg border border-gray-100">
    <div class="absolute top-6 left-8">
      <a href="index.php" class="flex items-center text-sm text-gray-400 hover:text-[#557251] transition-colors group">
        <svg class="w-4 h-4 mr-1 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        กลับสู่หน้าหลัก
      </a>
    </div>

    <div class="text-center mb-8">
      <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-100 text-[#557251] mb-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
        </svg>
      </div>
      <h2 class="text-2xl font-bold text-gray-900">ยินดีต้อนรับกลับมา</h2>
      <p class="mt-2 text-sm text-gray-600">
        ยังไม่มีบัญชี?
        <a href="register.php" class="font-bold text-[#557251] hover:underline">สมัครสมาชิกใหม่</a>
      </p>
    </div>

    <form class="space-y-6" action="login_db.php" method="POST">

      <div>
        <label for="email-address" class="block text-sm font-bold text-gray-700 mb-1">อีเมล</label>
        <input id="email-address" name="Email" type="email" required
          value="<?php echo $email_value; ?>"
          class="block w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 placeholder-gray-400 focus:border-[#557251] focus:ring-1 focus:ring-[#557251] outline-none transition"
          placeholder="your@email.com" />
      </div>

      <div>
        <label for="password" class="block text-sm font-bold text-gray-700 mb-1">รหัสผ่าน</label>
        <div class="relative">
          <input id="password" name="Password" type="password" required
            class="block w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 placeholder-gray-400 focus:border-[#557251] focus:ring-1 focus:ring-[#557251] outline-none transition pr-12"
            placeholder="••••••••" />

          <button type="button" onclick="togglePassword('password', 'icon-pass')" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-gray-600 focus:outline-none cursor-pointer" tabindex="-1">
            <svg id="icon-pass" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
            </svg>
          </button>
        </div>
      </div>

      <div class="flex items-center justify-between">
        <div class="flex items-center">
          <input id="remember-me" name="remember_me" type="checkbox"
            class="h-4 w-4 rounded border-gray-300 text-[#557251] focus:ring-[#557251] cursor-pointer"
            <?php if ($email_value != '') echo 'checked'; ?> />
          <label for="remember-me" class="ml-2 block text-sm text-gray-700 cursor-pointer">
            จดจำฉันไว้ในระบบ
          </label>
        </div>

        <div class="text-sm">
          <a href="forgot_password.php" class="font-bold text-[#557251] hover:underline">
            ลืมรหัสผ่าน?
          </a>
        </div>
      </div>

      <button type="submit" name="login_user" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-[#557251] hover:bg-[#445b41] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#557251] transition transform active:scale-95">
        เข้าสู่ระบบ
      </button>
    </form>

    <div class="mt-8 pt-6 border-t border-gray-100 text-center">
      <a href="admin_login.php" class="inline-flex items-center text-xs font-bold text-gray-400 hover:text-[#557251] transition">
        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
        </svg>
        เข้าสู่ระบบผู้ดูแลระบบ (Admin)
      </a>
    </div>

  </div>

  <script>
    function togglePassword(inputId, iconId) {
      const input = document.getElementById(inputId);
      const icon = document.getElementById(iconId);

      if (input.type === "password") {
        input.type = "text";
        // เปลี่ยนเป็น Icon ตาเปิด
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />';
      } else {
        input.type = "password";
        // เปลี่ยนเป็น Icon ตาปิด
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
      }
    }
  </script>

</body>

</html>