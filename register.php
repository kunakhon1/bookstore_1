<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BookStation - Register</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="./img/logo4.png">

  <style>
    body {
      font-family: 'Sarabun', sans-serif;
    }

    select {
      appearance: none;
      background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='gray' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 0.7rem center;
      background-size: 1em;
    }

    select:disabled {
      background-color: #f3f4f6;
      cursor: not-allowed;
      color: #9ca3af;
    }

    /* คลาสสำหรับ Error (สีแดง) */
    .input-error {
      border-color: #ef4444 !important;
      /* red-500 */
      color: #ef4444 !important;
      background-color: #fef2f2 !important;
      /* red-50 */
    }

    .input-error:focus {
      --tw-ring-color: #ef4444 !important;
    }
  </style>
</head>

<body class="bg-[#fdfbf7]">
  <div class="flex min-h-screen items-center justify-center px-6 py-12 lg:px-8">
    <div class="relative w-full max-w-2xl space-y-8 bg-white p-10 rounded-2xl shadow-sm border border-gray-100">
      <div class="absolute top-6 left-8">
        <a href="index.php" class="flex items-center text-sm text-gray-400 hover:text-[#557251] transition-colors group">
          <svg class="w-4 h-4 mr-1 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
          </svg>
          กลับสู่หน้าหลัก
        </a>
      </div>
      <div>
        <h2 class="text-center text-3xl font-bold tracking-tight text-gray-900">สร้างบัญชีใหม่</h2>
        <p class="mt-2 text-center text-sm text-gray-600">
          มีบัญชีอยู่แล้ว?
          <a href="login.php" class="font-semibold text-[#557251] hover:text-[#445b41]">เข้าสู่ระบบ</a>
        </p>
      </div>

      <form class="mt-8 space-y-8" action="register_db.php" method="POST" autocomplete="off" onsubmit="return validateForm()">

        <div>
          <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-100 pb-2 mb-4">ข้อมูลส่วนตัว</h3>
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div>
              <label class="block text-sm font-medium text-gray-700">ชื่อผู้ใช้</label>
              <input type="text" name="Name" required
                oninput="this.value = this.value.replace(/[^a-zA-Zก-๙]/g, '')"
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#557251] focus:ring-1 focus:ring-[#557251] outline-none">
              <p class="text-[10px] text-gray-400 mt-1">*เฉพาะภาษาไทยหรืออังกฤษ</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">นามสกุล</label>
              <input type="text" name="Surname" required
                oninput="this.value = this.value.replace(/[^a-zA-Zก-๙]/g, '')"
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#557251] focus:ring-1 focus:ring-[#557251] outline-none">
            </div>

            <div class="sm:col-span-2">
              <label class="block text-sm font-medium text-gray-700">อีเมล</label>
              <input type="email" name="Email" required class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#557251] focus:ring-1 focus:ring-[#557251] outline-none" placeholder="name@example.com">
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">รหัสผ่าน (ขั้นต่ำ 6 ตัว)</label>
              <div class="relative mt-1">
                <input type="password" name="Password" id="password" minlength="6" required
                  class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#557251] focus:ring-1 focus:ring-[#557251] outline-none pr-10">
                <button type="button" onclick="togglePassword('password', 'icon-pass')" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 focus:outline-none" tabindex="-1">
                  <svg id="icon-pass" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                  </svg>
                </button>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">ยืนยันรหัสผ่าน</label>
              <div class="relative mt-1">
                <input type="password" name="Confirm_Password" id="confirm_password" minlength="6" required
                  class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#557251] focus:ring-1 focus:ring-[#557251] outline-none pr-10">
                <button type="button" onclick="togglePassword('confirm_password', 'icon-confirm')" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 focus:outline-none" tabindex="-1">
                  <svg id="icon-confirm" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>

        <div>
          <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-100 pb-2 mb-4">ที่อยู่จัดส่ง</h3>
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="sm:col-span-2">
              <label class="block text-sm font-medium text-gray-700">เบอร์โทรศัพท์</label>
              <input type="tel" name="Tel" id="tel" required maxlength="12"
                oninput="formatPhoneNumber(this)"
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#557251] focus:ring-1 focus:ring-[#557251] outline-none transition-colors duration-200"
                placeholder="08x-xxx-xxxx">
              <p id="tel-error" class="text-xs text-red-500 mt-1 hidden">กรุณากรอกเบอร์โทรศัพท์ให้ครบ 10 หลัก</p>
            </div>

            <div class="sm:col-span-2">
              <label class="block text-sm font-medium text-gray-700">บ้านเลขที่ / ที่อยู่</label>
              <input type="text" name="House_no" required class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#557251] focus:ring-1 focus:ring-[#557251] outline-none" placeholder="เช่น 123/45 หมู่ 8">
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">จังหวัด</label>
              <select id="province" name="Province" required class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#557251] focus:ring-1 focus:ring-[#557251] outline-none cursor-pointer bg-white">
                <option value="" selected disabled>กำลังโหลดข้อมูล...</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">อำเภอ / เขต</label>
              <select id="amphure" name="District" required disabled class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#557251] focus:ring-1 focus:ring-[#557251] outline-none cursor-pointer">
                <option value="" selected disabled>-- เลือกจังหวัดก่อน --</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">ตำบล / แขวง</label>
              <select id="tambon" name="Sub_district" required disabled class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#557251] focus:ring-1 focus:ring-[#557251] outline-none cursor-pointer">
                <option value="" selected disabled>-- เลือกอำเภอก่อน --</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">รหัสไปรษณีย์</label>
              <input type="text" id="zipcode" name="Postcode" required readonly
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm bg-gray-100 text-gray-600 focus:outline-none cursor-default">
            </div>

          </div>
        </div>

        <div class="space-y-4">
          <div class="flex items-start">
            <div class="flex h-5 items-center">
              <input id="terms" type="checkbox" required class="h-4 w-4 rounded border-gray-300 text-[#557251] focus:ring-[#557251]">
            </div>
            <div class="ml-3 text-sm">
              <label for="terms" class="text-gray-600">ฉันยอมรับเงื่อนไขการใช้งานและนโยบายความเป็นส่วนตัว</label>
            </div>
          </div>

          <button type="submit" name="register_user" class="block w-full rounded-md bg-[#557251] px-3 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#445b41] transition text-center">
            ยืนยันการสมัครสมาชิก
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function togglePassword(inputId, iconId) {
      const input = document.getElementById(inputId);
      const icon = document.getElementById(iconId);

      if (input.type === "password") {
        input.type = "text";
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />';
      } else {
        input.type = "password";
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
      }
    }
  </script>

  <script>
    // 1. จัดรูปแบบ 08x-xxx-xxxx
    function formatPhoneNumber(input) {
      // เอาสีแดงออกเมื่อเริ่มพิมพ์แก้ไข
      input.classList.remove('input-error');
      document.getElementById('tel-error').classList.add('hidden');

      let value = input.value.replace(/\D/g, "");
      let formattedValue = "";
      if (value.length > 0) {
        formattedValue += value.substring(0, 3);
        if (value.length >= 4) {
          formattedValue += "-" + value.substring(3, 6);
        }
        if (value.length >= 7) {
          formattedValue += "-" + value.substring(6, 10);
        }
      }
      input.value = formattedValue;
    }

    // 2. ฟังก์ชันตรวจสอบก่อนกดปุ่ม Submit
    function validateForm() {
      const telInput = document.getElementById('tel');
      const telError = document.getElementById('tel-error');
      const telValue = telInput.value;

      // เช็คความยาว (ต้องมี 12 ตัวอักษร คือ ตัวเลข 10 + ขีด 2)
      if (telValue.length < 12) {
        alert("กรุณากรอกเบอร์โทรศัพท์ให้ครบ 10 หลัก"); // แจ้งเตือน Alert

        // ทำให้ช่องเป็นสีแดง
        telInput.classList.add('input-error');
        // แสดงข้อความใต้ช่อง
        telError.classList.remove('hidden');

        telInput.focus(); // โฟกัสไปที่ช่องนั้น
        return false; // ห้ามส่งฟอร์ม (Prevent Submit)
      }
      return true; // อนุญาตให้ส่ง
    }
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const provinceSelect = document.getElementById('province');
      const amphureSelect = document.getElementById('amphure');
      const tambonSelect = document.getElementById('tambon');
      const zipcodeInput = document.getElementById('zipcode');

      fetch('thai_provinces.json')
        .then(response => {
          if (!response.ok) throw new Error('Network response was not ok');
          return response.json();
        })
        .then(data => {
          provinceSelect.innerHTML = '<option value="" selected disabled>-- เลือกจังหวัด --</option>';
          data.sort((a, b) => a.name_th.localeCompare(b.name_th));

          data.forEach(province => {
            const option = document.createElement('option');
            option.value = province.name_th;
            option.textContent = province.name_th;
            provinceSelect.appendChild(option);
          });

          provinceSelect.addEventListener('change', function() {
            amphureSelect.innerHTML = '<option value="" selected disabled>-- เลือกอำเภอ --</option>';
            tambonSelect.innerHTML = '<option value="" selected disabled>-- เลือกตำบล --</option>';
            zipcodeInput.value = '';
            amphureSelect.disabled = false;
            tambonSelect.disabled = true;

            const selectedProvince = data.find(p => p.name_th === this.value);
            if (selectedProvince) {
              const districts = selectedProvince.districts || selectedProvince.amphure || [];
              districts.forEach(dist => {
                const option = document.createElement('option');
                option.value = dist.name_th;
                option.textContent = dist.name_th;
                amphureSelect.appendChild(option);
              });
            }
          });

          amphureSelect.addEventListener('change', function() {
            tambonSelect.innerHTML = '<option value="" selected disabled>-- เลือกตำบล --</option>';
            zipcodeInput.value = '';
            tambonSelect.disabled = false;

            const selectedProvince = data.find(p => p.name_th === provinceSelect.value);
            const districts = selectedProvince ? (selectedProvince.districts || selectedProvince.amphure || []) : [];
            const selectedDistrict = districts.find(d => d.name_th === this.value);

            if (selectedDistrict) {
              const subs = selectedDistrict.sub_districts || selectedDistrict.tambon || [];
              subs.forEach(sub => {
                const option = document.createElement('option');
                option.value = sub.name_th;
                option.textContent = sub.name_th;
                option.dataset.zipcode = sub.zip_code || '';
                tambonSelect.appendChild(option);
              });
            }
          });

          tambonSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption && selectedOption.dataset.zipcode) {
              zipcodeInput.value = selectedOption.dataset.zipcode;
            } else {
              zipcodeInput.value = '';
            }
          });
        })
        .catch(error => {
          console.error('Error loading address data:', error);
          provinceSelect.innerHTML = '<option value="" disabled>ไม่พบไฟล์ thai_provinces.json</option>';
        });
    });
  </script>

</body>

</html>