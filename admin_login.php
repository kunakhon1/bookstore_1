<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login - BookStation</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Sarabun', sans-serif;
    }
  </style>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4">

  <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-lg border border-gray-200">
    <div class="text-center mb-8">
      <h1 class="text-2xl font-bold text-gray-800">Admin Panel</h1>
      <p class="text-gray-500 text-sm mt-1">ระบบจัดการหลังบ้าน</p>
    </div>

    <form action="admin_login_db.php" method="POST" class="space-y-6">
      <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">Email (Admin)</label>
        <input type="email" name="Email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 outline-none transition" placeholder="admin@gmail.com">
      </div>

      <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">Password</label>
        <input type="password" name="Password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 outline-none transition" placeholder="••••••••">
      </div>

      <button type="submit" name="login_admin" class="w-full bg-gray-800 hover:bg-black text-white font-bold py-3 rounded-lg transition shadow-md">
        เข้าสู่ระบบ
      </button>
    </form>

    <div class="mt-6 text-center">
      <a href="login.php" class="text-sm text-gray-400 hover:text-gray-600">← กลับไปหน้าล็อกอินลูกค้า</a>
    </div>
  </div>

</body>

</html>