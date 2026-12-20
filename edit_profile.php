<?php
session_start();
require_once 'connect.php';

// เช็คว่าล็อกอินหรือยัง
if (!isset($_SESSION['customer_id'])) {
    header("location: login.php");
    exit();
}

$id = $_SESSION['customer_id'];

// ดึงข้อมูลลูกค้าปัจจุบัน
$sql = "SELECT * FROM customer WHERE Customer_ID = '$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>แก้ไขข้อมูลส่วนตัว - BookStation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php require_once 'header.php'; ?>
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
        }

        .input-error {
            border-color: #ef4444 !important;
            color: #ef4444 !important;
            background-color: #fef2f2 !important;
        }

        .input-error:focus {
            --tw-ring-color: #ef4444 !important;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <main class="flex-grow mx-auto max-w-2xl px-4 py-10 w-full">
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
            <div class="flex items-center justify-between mb-6 border-b pb-4">
                <h1 class="text-2xl font-bold text-gray-900">แก้ไขข้อมูลส่วนตัว</h1>
                <a href="index.php" class="p-2 rounded-full text-gray-400 hover:bg-red-100 hover:text-red-600 transition" title="ปิดหน้านี้">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>
            </div>

            <form action="edit_profile_db.php" method="POST" autocomplete="off" onsubmit="return validateForm()">
                <div class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">ชื่อ</label>
                            <input type="text" name="Name" value="<?php echo htmlspecialchars($row['Name']); ?>" required oninput="this.value = this.value.replace(/[^a-zA-Zก-๙]/g, '')" class="track-change w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#557251] focus:border-[#557251] outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">นามสกุล</label>
                            <input type="text" name="Surname" value="<?php echo htmlspecialchars($row['Surname']); ?>" required oninput="this.value = this.value.replace(/[^a-zA-Zก-๙]/g, '')" class="track-change w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#557251] focus:border-[#557251] outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">เบอร์โทรศัพท์</label>
                        <input type="tel" name="Tel" id="tel" value="<?php echo htmlspecialchars($row['Tel']); ?>" required maxlength="12" oninput="formatPhoneNumber(this)" placeholder="08x-xxx-xxxx" class="track-change w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#557251] focus:border-[#557251] outline-none transition-colors duration-200">
                        <p id="tel-error" class="text-xs text-red-500 mt-1 hidden">กรุณากรอกเบอร์โทรศัพท์ให้ครบ 10 หลัก</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">อีเมล <span class="text-xs font-normal text-gray-400">(ไม่สามารถแก้ไขได้)</span></label>
                        <input type="email" value="<?php echo htmlspecialchars($row['Email']); ?>" readonly class="w-full rounded-lg border border-gray-200 px-4 py-2 bg-gray-100 text-gray-500 cursor-not-allowed">
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">ที่อยู่จัดส่ง</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">บ้านเลขที่ / หมู่บ้าน</label>
                                <input type="text" name="House_no" value="<?php echo htmlspecialchars($row['House_no']); ?>" required class="track-change w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#557251] focus:border-[#557251] outline-none">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">จังหวัด</label>
                                    <select id="province" name="Province" required class="track-change w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#557251] focus:border-[#557251] outline-none bg-white cursor-pointer">
                                        <option value="" disabled>กำลังโหลด...</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">อำเภอ / เขต</label>
                                    <select id="amphure" name="District" required class="track-change w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#557251] focus:border-[#557251] outline-none bg-white cursor-pointer">
                                        <option value="" disabled>-- เลือกจังหวัดก่อน --</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">ตำบล / แขวง</label>
                                    <select id="tambon" name="Sub_district" required class="track-change w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#557251] focus:border-[#557251] outline-none bg-white cursor-pointer">
                                        <option value="" disabled>-- เลือกอำเภอก่อน --</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">รหัสไปรษณีย์</label>
                                    <input type="text" id="zipcode" name="Postcode" value="<?php echo htmlspecialchars($row['Postcode']); ?>" required readonly class="w-full rounded-lg border border-gray-300 px-4 py-2 bg-gray-100 text-gray-600 focus:outline-none cursor-default">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">รหัสผ่าน</h3>
                            <p class="text-sm text-gray-500">จัดการรหัสผ่านและรักษาความปลอดภัย</p>
                        </div>
                        <button type="button" onclick="promptCurrentPassword()" class="px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition text-sm">
                            เปลี่ยนรหัสผ่าน
                        </button>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <button type="submit" name="update_profile" class="w-full bg-[#557251] text-white py-3 rounded-lg font-bold hover:bg-[#445b41] transition shadow-md">
                            บันทึกการเปลี่ยนแปลง
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <?php require_once 'footer.php'; ?>

    <script>
        // ==========================================
        // 1. ระบบตรวจจับการแก้ไขข้อมูล (Unsaved Changes)
        // ==========================================
        let isFormDirty = false;

        // ดักจับการพิมพ์/เลือกข้อมูลในทุก input/select ที่มีคลาส .track-change
        document.querySelectorAll('.track-change').forEach(input => {
            input.addEventListener('input', () => {
                isFormDirty = true;
            });
            input.addEventListener('change', () => {
                isFormDirty = true;
            });
        });

        // ถามก่อนปิดหรือเปลี่ยนหน้า (Browser จะเด้ง Alert พื้นฐานของตัวเอง)
        window.addEventListener('beforeunload', function(e) {
            if (isFormDirty) {
                // ต้องมีคำสั่งนี้ Browser ถึงจะเด้งถาม
                e.preventDefault();
                e.returnValue = '';
            }
        });

        // ==========================================
        // 2. จัดรูปแบบเบอร์โทรศัพท์ (08x-xxx-xxxx)
        // ==========================================
        function formatPhoneNumber(input) {
            isFormDirty = true; // อัปเดตสถานะด้วย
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

        // ==========================================
        // 3. ตรวจสอบความถูกต้องก่อนกดบันทึก
        // ==========================================
        function validateForm() {
            const telInput = document.getElementById('tel');
            const telError = document.getElementById('tel-error');

            if (telInput.value.length < 12) {
                Swal.fire({
                    icon: 'warning',
                    title: 'ตรวจสอบเบอร์โทรศัพท์',
                    text: 'กรุณากรอกเบอร์โทรศัพท์ให้ครบ 10 หลัก',
                    confirmButtonColor: '#557251'
                });
                telInput.classList.add('input-error');
                telError.classList.remove('hidden');
                telInput.focus();
                return false;
            }

            // ถ้าผ่านให้ปิดการแจ้งเตือน Unsaved Changes ก่อน Submit
            isFormDirty = false;
            return true;
        }

        // ==========================================
        // 4. ระบบที่อยู่ (JSON) - โค้ดเดิม
        // ==========================================
        const oldProvince = "<?php echo $row['Province']; ?>";
        const oldDistrict = "<?php echo $row['District']; ?>";
        const oldSubDistrict = "<?php echo $row['Sub_district']; ?>";

        document.addEventListener('DOMContentLoaded', () => {
            const telInput = document.getElementById('tel');
            if (telInput.value) formatPhoneNumber(telInput);
            isFormDirty = false; // รีเซ็ตเพราะตอนฟอร์แมตครั้งแรกมันถือว่าแก้

            const provinceSelect = document.getElementById('province');
            const amphureSelect = document.getElementById('amphure');
            const tambonSelect = document.getElementById('tambon');
            const zipcodeInput = document.getElementById('zipcode');

            const createOption = (value, text, selectedValue) => {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = text;
                if (value === selectedValue) option.selected = true;
                return option;
            };

            fetch('thai_provinces.json').then(res => res.json()).then(data => {
                provinceSelect.innerHTML = '<option value="" disabled>-- เลือกจังหวัด --</option>';
                data.sort((a, b) => a.name_th.localeCompare(b.name_th));
                data.forEach(p => provinceSelect.appendChild(createOption(p.name_th, p.name_th, oldProvince)));

                const loadDistricts = (provinceName, selectedDist = null) => {
                    amphureSelect.innerHTML = '<option value="" disabled selected>-- เลือกอำเภอ --</option>';
                    tambonSelect.innerHTML = '<option value="" disabled selected>-- เลือกตำบล --</option>';
                    amphureSelect.disabled = false;
                    const province = data.find(p => p.name_th === provinceName);
                    if (province) province.districts.forEach(d => amphureSelect.appendChild(createOption(d.name_th, d.name_th, selectedDist)));
                };

                const loadSubDistricts = (provinceName, districtName, selectedSub = null) => {
                    tambonSelect.innerHTML = '<option value="" disabled selected>-- เลือกตำบล --</option>';
                    tambonSelect.disabled = false;
                    const province = data.find(p => p.name_th === provinceName);
                    if (province) {
                        const district = province.districts.find(d => d.name_th === districtName);
                        if (district) district.sub_districts.forEach(s => {
                            const option = createOption(s.name_th, s.name_th, selectedSub);
                            option.dataset.zipcode = s.zip_code || '';
                            tambonSelect.appendChild(option);
                        });
                    }
                };

                if (oldProvince) {
                    loadDistricts(oldProvince, oldDistrict);
                    if (oldDistrict) loadSubDistricts(oldProvince, oldDistrict, oldSubDistrict);
                }

                provinceSelect.addEventListener('change', function() {
                    loadDistricts(this.value);
                    zipcodeInput.value = '';
                });
                amphureSelect.addEventListener('change', function() {
                    loadSubDistricts(provinceSelect.value, this.value);
                    zipcodeInput.value = '';
                });
                tambonSelect.addEventListener('change', function() {
                    const option = this.options[this.selectedIndex];
                    if (option && option.dataset.zipcode) zipcodeInput.value = option.dataset.zipcode;
                });
            });
        });

        // ==========================================
        // ระบบ Pop-up ยืนยันรหัสผ่านก่อนเปลี่ยน (มีปุ่มเปิดปิดตา)
        // ==========================================
        function promptCurrentPassword() {
            Swal.fire({
                title: 'ยืนยันตัวตน',
                text: 'กรุณากรอกรหัสผ่านปัจจุบันของคุณเพื่อดำเนินการต่อ',
                // ใช้ html สร้างช่องใส่รหัสผ่านที่มีปุ่มลูกตา แทน input ธรรมดาของ Swal
                html: `
                    <div class="relative mt-4 max-w-sm mx-auto">
                        <input type="password" id="swal-input-password" class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-[#557251] focus:border-[#557251] outline-none pr-10 text-left" placeholder="รหัสผ่านปัจจุบัน">
                        <button type="button" onclick="toggleSwalPassword()" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg id="swal-icon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'ยืนยัน',
                cancelButtonText: 'ยกเลิก',
                confirmButtonColor: '#557251',
                showLoaderOnConfirm: true,
                didOpen: () => {
                    // ทำให้สามารถกด Enter ในช่องเพื่อยืนยันได้เลย
                    const input = document.getElementById('swal-input-password');
                    input.focus();
                    input.addEventListener('keypress', (e) => {
                        if (e.key === 'Enter') {
                            Swal.clickConfirm();
                        }
                    });
                },
                preConfirm: () => {
                    // ดึงค่าจากช่อง input ที่เราสร้างเอง
                    const password = document.getElementById('swal-input-password').value;
                    if (!password) {
                        Swal.showValidationMessage('กรุณากรอกรหัสผ่าน!');
                        return false;
                    }
                    // ส่งไปตรวจ
                    return fetch('verify_password_ajax.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: 'current_password=' + encodeURIComponent(password)
                        })
                        .then(response => response.json())
                        .catch(error => {
                            Swal.showValidationMessage(`เกิดข้อผิดพลาด: ${error}`);
                        });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    if (result.value.status === 'success') {
                        // ปิดสถานะ unsaved changes ก่อนเปลี่ยนหน้า
                        isFormDirty = false;
                        window.location.href = 'change_password.php';
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'ผิดพลาด',
                            text: result.value.message,
                            confirmButtonColor: '#557251'
                        });
                    }
                }
            });
        }

        // ฟังก์ชันสลับการมองเห็นรหัสใน Pop-up ของ SweetAlert
        function toggleSwalPassword() {
            const input = document.getElementById('swal-input-password');
            const icon = document.getElementById('swal-icon');
            if (input.type === "password") {
                input.type = "text";
                // ตาเปิด
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
            } else {
                input.type = "password";
                // ตาปิด
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
            }
        }
    </script>
</body>

</html>