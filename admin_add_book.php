<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION['is_admin'])) {
    header('location: admin_login.php');
    exit();
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>เพิ่มสินค้าใหม่ - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }

        /* ซ่อนลูกศรใน input number */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen text-gray-800 font-sans">

    <div class="flex min-h-screen">

        <?php require_once 'admin_sidebar.php'; ?>

        <main class="flex-1 md:ml-64 p-8">
            <nav class="flex text-sm text-gray-500 mb-6">
                <a href="admin_index.php" class="hover:text-emerald-600 hover:underline">หน้าหลัก</a>
                <span class="mx-2">/</span>
                <span class="text-emerald-700 font-bold">เพิ่มสินค้าใหม่</span>
            </nav>

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">เพิ่มสินค้าลงคลัง</h1>
                    <p class="text-sm text-gray-500 mt-1">กรอกข้อมูลหนังสือให้ครบถ้วนเพื่อแสดงผลบนหน้าเว็บไซต์</p>
                </div>
                <button type="submit" form="addBookForm" name="btn_add" class="flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg font-bold shadow-md hover:shadow-lg transition-all transform active:scale-95 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                    </svg>
                    บันทึกข้อมูล
                </button>
            </div>

            <form id="addBookForm" action="admin_add_db.php" method="POST" enctype="multipart/form-data">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                                <h3 class="font-bold text-gray-700 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    ข้อมูลทั่วไป
                                </h3>
                            </div>
                            <div class="p-6 space-y-5">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">ชื่อหนังสือ <span class="text-red-500">*</span></label>
                                    <input type="text" name="Book_Name" id="book_name" required class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none transition-all placeholder-gray-400" placeholder="ระบุชื่อหนังสือฉบับเต็ม">
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-1">ผู้แต่ง <span class="text-red-500">*</span></label>
                                        <input type="text" name="Author" required class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none transition-all" placeholder="ชื่อนักเขียน">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-1">สำนักพิมพ์ <span class="text-red-500">*</span></label>
                                        <input type="text" name="Publisher" required class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none transition-all" placeholder="ชื่อสำนักพิมพ์">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">เรื่องย่อ / รายละเอียด</label>
                                    <textarea name="Detail" rows="6" class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none transition-all resize-none" placeholder="เขียนคำโปรย คำนำ หรือเรื่องย่อของหนังสือ..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                                <h3 class="font-bold text-gray-700 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    การขาย
                                </h3>
                            </div>
                            <div class="p-6 space-y-5">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">หมวดหมู่</label>
                                    <div class="relative">
                                        <select name="Catagory_ID" required class="w-full pl-4 pr-10 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none appearance-none">
                                            <option value="">-- เลือกหมวดหมู่ --</option>
                                            <?php
                                            if ($conn) {
                                                $res = mysqli_query($conn, "SELECT * FROM catagory ORDER BY Catagory_ID ASC");
                                                while ($row = mysqli_fetch_array($res)) {
                                                    echo "<option value='" . $row['Catagory_ID'] . "'>" . $row['Catagory_Name'] . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">ราคาขาย (บาท)</label>
                                    <input type="number" name="Price" min="0" step="0.01" required
                                        class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none transition-all"
                                        placeholder="0.00"
                                        oninput="if(this.value < 0) this.value = 0;">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">จำนวนสต็อก (เล่ม)</label>
                                    <input type="number" name="Stock_Remain" min="0" required
                                        class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none transition-all"
                                        placeholder="0"
                                        oninput="if(this.value < 0) this.value = 0;">
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                                <h3 class="font-bold text-gray-700 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    รูปหน้าปก
                                </h3>
                                <button type="button" id="btn-remove" class="hidden text-xs font-bold text-red-500 hover:text-red-700 flex items-center gap-1 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    ยกเลิก
                                </button>
                            </div>
                            <div class="p-6">
                                <div id="dropzone" class="relative border-2 border-dashed border-gray-300 rounded-xl w-full h-64 flex items-center justify-center text-center hover:bg-gray-50 hover:border-emerald-400 transition-all cursor-pointer overflow-hidden">
                                    <input type="file" name="Cover" id="file-input" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20">

                                    <div id="upload-placeholder" class="space-y-2 z-10">
                                        <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mx-auto">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                            </svg>
                                        </div>
                                        <p class="text-sm font-medium text-gray-600">คลิกเพื่อเลือกไฟล์รูปภาพ</p>
                                        <p class="text-xs text-gray-400">JPG, PNG, GIF</p>
                                    </div>

                                    <img id="img-preview" src="#" alt="Preview" class="hidden absolute inset-0 w-full h-full object-contain bg-white z-10">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </main>
    </div>

    <script>
        const fileInput = document.getElementById('file-input');
        const imgPreview = document.getElementById('img-preview');
        const placeholder = document.getElementById('upload-placeholder');
        const btnRemove = document.getElementById('btn-remove');
        const dropzone = document.getElementById('dropzone');

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imgPreview.src = e.target.result;
                    imgPreview.classList.remove('hidden'); // แสดงรูป
                    placeholder.classList.add('hidden'); // ซ่อนข้อความเริ่มต้น
                    btnRemove.classList.remove('hidden'); // แสดงปุ่มยกเลิก

                    // เปลี่ยนสีกรอบให้เป็นสีเขียวเมื่อเลือกรูปแล้ว
                    dropzone.classList.remove('border-gray-300');
                    dropzone.classList.add('border-emerald-500', 'border-solid');
                }
                reader.readAsDataURL(file);
            }
        });

        // ปุ่มยกเลิกการเลือกรูป
        btnRemove.addEventListener('click', function() {
            fileInput.value = ""; // ล้างค่าไฟล์
            imgPreview.src = "#";
            imgPreview.classList.add('hidden'); // ซ่อนรูป
            placeholder.classList.remove('hidden'); // แสดงข้อความเริ่มต้น
            btnRemove.classList.add('hidden'); // ซ่อนปุ่มยกเลิก

            // คืนค่าสีกรอบเดิม
            dropzone.classList.add('border-gray-300', 'border-dashed');
            dropzone.classList.remove('border-emerald-500', 'border-solid');
        });


        // --------------------------------------------------
    // ฟังก์ชันเช็คชื่อซ้ำแบบ Real-time
    // --------------------------------------------------
    const nameInput = document.getElementById('book_name'); // ต้องแน่ใจว่า input ชื่อหนังสือมี id="book_name"
    const submitBtn = document.querySelector('button[name="btn_add"]'); // ปุ่มบันทึก
    
    // สร้างตัวแจ้งเตือนใต้ช่องชื่อหนังสือ
    const msgSpan = document.createElement('span');
    msgSpan.style.fontSize = "12px";
    msgSpan.style.fontWeight = "bold";
    msgSpan.style.marginTop = "4px";
    msgSpan.style.display = "block";
    nameInput.parentNode.appendChild(msgSpan);

    nameInput.addEventListener('keyup', function() {
        const val = this.value.trim();

        if (val === "") {
            msgSpan.innerText = "";
            nameInput.classList.remove('border-red-500', 'border-green-500');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            return;
        }

        // ส่งค่าไปเช็คหลังบ้านด้วย AJAX
        const formData = new FormData();
        formData.append('book_name', val);

        fetch('check_duplicate.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(status => {
            if (status.trim() === 'duplicate') {
                // กรณีชื่อซ้ำ
                msgSpan.innerText = "❌ ชื่อหนังสือนี้มีอยู่ในระบบแล้ว (กรุณาเปลี่ยนชื่อ)";
                msgSpan.className = "text-red-500";
                nameInput.classList.add('border-red-500');
                nameInput.classList.remove('border-green-500');
                
                // ปิดปุ่มบันทึก ไม่ให้กด
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                // กรณีชื่อไม่ซ้ำ
                msgSpan.innerText = "✅ ชื่อนี้สามารถใช้ได้";
                msgSpan.className = "text-green-600";
                nameInput.classList.remove('border-red-500');
                nameInput.classList.add('border-green-500');
                
                // เปิดปุ่มบันทึก
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        });
    });       
    </script>
</body>

</html>