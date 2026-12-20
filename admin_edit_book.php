<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION['is_admin'])) {
    header('location: admin_login.php');
    exit();
}

// รับค่า ID ที่จะแก้ไข
if (!isset($_GET['id'])) {
    header('location: admin_product_list.php');
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// 1. ดึงข้อมูลหนังสือ
$sql = "SELECT * FROM book WHERE Book_ID = '$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "ไม่พบข้อมูลสินค้า";
    exit();
}

// 2. ดึงราคาปัจจุบัน
$sql_price = "SELECT Price FROM history_price WHERE Book_ID = '$id' ORDER BY History_Price_ID DESC LIMIT 1";
$res_price = mysqli_query($conn, $sql_price);
$row_price = mysqli_fetch_assoc($res_price);
$current_price = $row_price ? $row_price['Price'] : 0;

// 3. เช็คสถานะ Draft
$is_draft = (strpos($row['Detail'], '[DRAFT]') !== false);
// ลบคำว่า [DRAFT] ออกเพื่อนำไปแสดงใน Editor
$detail_clean = str_replace(" [DRAFT]", "", $row['Detail']);
$detail_clean = str_replace("[DRAFT]", "", $detail_clean);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>แก้ไขสินค้า - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; }
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    </style>
</head>

<body class="bg-gray-50 min-h-screen text-gray-800 font-sans">

    <div class="flex min-h-screen">
        <?php require_once 'admin_sidebar.php'; ?>

        <main class="flex-1 md:ml-64 p-8">
            <nav class="flex text-sm text-gray-500 mb-6">
                <a href="admin_index.php" class="hover:text-emerald-600 hover:underline">หน้าหลัก</a>
                <span class="mx-2">/</span>
                <a href="admin_product_list.php" class="hover:text-emerald-600 hover:underline">รายการสินค้า</a>
                <span class="mx-2">/</span>
                <span class="text-emerald-700 font-bold">แก้ไขสินค้า: <?php echo $row['Book_Name']; ?></span>
            </nav>

            <div class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-bold text-gray-800">แก้ไขข้อมูลสินค้า</h1>
                <button type="submit" form="editForm" name="btn_update" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg font-bold shadow-md transition-all text-sm flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    บันทึกการแก้ไข
                </button>
            </div>

            <form id="editForm" action="admin_edit_db.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="Book_ID" value="<?php echo $row['Book_ID']; ?>">
                <input type="hidden" name="Old_Cover" value="<?php echo $row['Cover']; ?>">
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden p-6 space-y-5">
                            <h3 class="font-bold text-gray-700 border-b pb-2 mb-4">ข้อมูลทั่วไป</h3>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">ชื่อหนังสือ</label>
                                <input type="text" id="book_name" name="Book_Name" value="<?php echo htmlspecialchars($row['Book_Name']); ?>" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>

                            <div class="grid grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">ผู้แต่ง</label>
                                    <input type="text" name="Author" value="<?php echo htmlspecialchars($row['Author']); ?>" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">สำนักพิมพ์</label>
                                    <input type="text" name="Publisher" value="<?php echo htmlspecialchars($row['Publisher']); ?>" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">รายละเอียดสินค้า</label>
                                <textarea name="Detail" rows="6" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none"><?php echo htmlspecialchars($detail_clean); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden p-6 space-y-5">
                            <h3 class="font-bold text-gray-700 border-b pb-2 mb-4">การขาย & สถานะ</h3>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-3">สถานะการแสดงผล</label>
                                
                                <input type="hidden" name="Status" id="statusInput" value="<?php echo $is_draft ? 'draft' : 'publish'; ?>">

                                <div class="flex items-center">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="statusToggle" class="sr-only peer" <?php echo !$is_draft ? 'checked' : ''; ?>>
                                        
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                                        
                                        <span id="statusLabel" class="ml-3 text-sm font-bold <?php echo !$is_draft ? 'text-emerald-600' : 'text-gray-500'; ?>">
                                            <?php echo !$is_draft ? 'แสดง' : 'ไม่แสดง'; ?>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">หมวดหมู่</label>
                                <select name="Catagory_ID" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none cursor-pointer">
                                    <?php
                                    $res_cat = mysqli_query($conn, "SELECT * FROM catagory");
                                    while ($cat = mysqli_fetch_assoc($res_cat)) {
                                        $selected = ($cat['Catagory_ID'] == $row['Catagory_ID']) ? 'selected' : '';
                                        echo "<option value='{$cat['Catagory_ID']}' $selected>{$cat['Catagory_Name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">ราคาขาย (บาท)</label>
                                <input type="number" name="Price" value="<?php echo $current_price; ?>" step="0.01" min="0" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">จำนวนสต็อก(เล่ม)</label>
                                <input type="number" name="Stock_Remain" value="<?php echo $row['Stock_Remain']; ?>" min="0" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden p-6">
                            <h3 class="font-bold text-gray-700 border-b pb-2 mb-4">รูปหน้าปก</h3>
                            <div class="text-center">
                                <img id="img-preview" src="uploads/<?php echo $row['Cover']; ?>" class="h-48 object-contain mx-auto mb-4 border rounded bg-gray-50">
                                <input type="file" name="Cover" id="file-input" class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                                <p class="text-xs text-gray-400 mt-2">เลือกไฟล์ใหม่เฉพาะเมื่อต้องการเปลี่ยนรูป</p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>

    <script>
        // ✅ 1. Script จัดการ Toggle Switch
        const statusToggle = document.getElementById('statusToggle');
        const statusInput = document.getElementById('statusInput');
        const statusLabel = document.getElementById('statusLabel');

        statusToggle.addEventListener('change', function() {
            if (this.checked) {
                // ถ้าเปิด -> สถานะ Publish
                statusInput.value = 'publish';
                statusLabel.textContent = 'แสดง';
                statusLabel.classList.remove('text-gray-500');
                statusLabel.classList.add('text-emerald-600');
            } else {
                // ถ้าปิด -> สถานะ Draft
                statusInput.value = 'draft';
                statusLabel.textContent = 'ไม่แสดง';
                statusLabel.classList.remove('text-emerald-600');
                statusLabel.classList.add('text-gray-500');
            }
        });

        // 2. Script เปลี่ยนรูป Preview
        const fileInput = document.getElementById('file-input');
        const imgPreview = document.getElementById('img-preview');

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imgPreview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        // 3. Script เช็คชื่อซ้ำ (เหมือนเดิม)
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.getElementById('book_name');
            const submitBtn = document.querySelector('button[name="btn_update"]'); 
            const bookId = document.querySelector('input[name="Book_ID"]').value;

            const msgSpan = document.createElement('span');
            msgSpan.style.fontSize = "13px";
            msgSpan.style.fontWeight = "bold";
            msgSpan.style.marginTop = "6px";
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

                const formData = new FormData();
                formData.append('book_name', val);
                formData.append('book_id', bookId); 

                fetch('check_duplicate.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(status => {
                    if (status.trim() === 'duplicate') {
                        msgSpan.innerHTML = "❌ ชื่อนี้ซ้ำกับเล่มอื่นในระบบ";
                        msgSpan.className = "text-red-500";
                        nameInput.classList.add('border-red-500');
                        nameInput.classList.remove('border-green-500');
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    } else {
                        msgSpan.innerHTML = "✅ ชื่อนี้ใช้ได้";
                        msgSpan.className = "text-green-600";
                        nameInput.classList.remove('border-red-500');
                        nameInput.classList.add('border-green-500');
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    }
                });
            });
        });
    </script>
</body>

</html>