<?php
session_start();
require_once 'connect.php';

// 1. เช็คสิทธิ์ Admin
if (!isset($_SESSION['is_admin'])) {
    header('location: admin_login.php');
    exit();
}

// 2. เช็คว่ามี ID ส่งมาไหม
if (!isset($_GET['id'])) {
    header('location: admin_orders.php');
    exit();
}

$order_id = mysqli_real_escape_string($conn, $_GET['id']);

// ===========================================================================
// ✅ 3. ส่วนบันทึกสถานะ + คืนสต็อก
// ===========================================================================
if (isset($_POST['btn_update_status'])) {
    $new_status = mysqli_real_escape_string($conn, $_POST['Status']);
    $oid = mysqli_real_escape_string($conn, $_POST['Order_ID']);
    
    // ป้องกันกรณีค่าว่าง (เผื่อหลุด validation ฝั่งหน้าบ้านมา)
    if ($new_status === "") {
        echo "<script>alert('กรุณาเลือกสถานะก่อนบันทึก'); window.history.back();</script>";
        exit();
    }

    // 3.1 เช็คสถานะปัจจุบันก่อน
    $sql_check = "SELECT Status FROM orders WHERE Order_ID = '$oid'";
    $res_check = mysqli_query($conn, $sql_check);
    $row_check = mysqli_fetch_assoc($res_check);
    $current_status = $row_check['Status'];

    // ถ้าสถานะเดิมคือ "ยกเลิก" อยู่แล้ว -> ห้ามแก้ไข
    if ($current_status == '0') {
        echo "<script>alert('❌ ออเดอร์นี้ถูกยกเลิกไปแล้ว ไม่สามารถแก้ไขได้'); window.location='admin_order_details.php?id=$oid';</script>";
        exit();
    }

    // 3.2 ถ้าสถานะใหม่คือ "ยกเลิก" (0) -> ให้คืนของเข้าสต็อก
    if ($new_status == '0') {
        $sql_items = "SELECT Book_ID, Amount FROM order_detail WHERE Order_ID = '$oid'";
        $res_items = mysqli_query($conn, $sql_items);
        
        while ($item = mysqli_fetch_assoc($res_items)) {
            $bid = $item['Book_ID'];
            $qty = $item['Amount'];
            // คืนสต็อก (+)
            mysqli_query($conn, "UPDATE book SET Stock_Remain = Stock_Remain + $qty WHERE Book_ID = '$bid'");
        }
    }

    // 3.3 อัปเดตสถานะออเดอร์
    $sql_update = "UPDATE orders SET Status = '$new_status' WHERE Order_ID = '$oid'";
    
    if (mysqli_query($conn, $sql_update)) {
        echo "<script>
                alert('บันทึกสถานะเรียบร้อยแล้ว');
                window.location='admin_order_details.php?id=$oid';
              </script>";
        exit();
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
// ===========================================================================


// 4. ดึงข้อมูลคำสั่งซื้อ
$sql = "SELECT o.*, c.Name, c.Surname, c.Email, c.Tel, 
        c.House_no, c.Sub_district, c.District, c.Province, c.Postcode
        FROM orders o
        JOIN customer c ON o.Customer_ID = c.Customer_ID
        WHERE o.Order_ID = '$order_id'";
$result = mysqli_query($conn, $sql);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    echo "<script>alert('ไม่พบข้อมูลคำสั่งซื้อ'); window.location='admin_orders.php';</script>";
    exit();
}

// 5. ดึงรายการสินค้า
$sql_items = "SELECT od.*, b.Book_Name, b.Cover, b.Book_ID 
              FROM order_detail od
              JOIN book b ON od.Book_ID = b.Book_ID
              WHERE od.Order_ID = '$order_id'";
$res_items = mysqli_query($conn, $sql_items);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>รายละเอียดคำสั่งซื้อ #<?php echo $order_id; ?> - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; }
    </style>
</head>

<body class="bg-gray-50 min-h-screen text-gray-800 font-sans">

    <div class="flex min-h-screen">
        <?php require_once 'admin_sidebar.php'; ?>

        <main class="flex-1 md:ml-64 p-8">
            <nav class="flex text-sm text-gray-500 mb-6">
                <a href="admin_index.php" class="hover:text-emerald-600 hover:underline">หน้าหลัก</a>
                <span class="mx-2">/</span>
                <a href="admin_orders.php" class="hover:text-emerald-600 hover:underline">ข้อมูลการสั่งซื้อ</a>
                <span class="mx-2">/</span>
                <span class="text-emerald-700 font-bold">รายละเอียดคำสั่งซื้อ #<?php echo str_pad($order_id, 5, '0', STR_PAD_LEFT); ?></span>
            </nav>

            <div class="flex flex-col xl:flex-row gap-6">

                <div class="flex-1 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                            <h3 class="font-bold text-gray-700 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                ข้อมูลลูกค้า
                            </h3>
                            <span class="text-xs text-gray-400">สั่งเมื่อ: <?php echo date('d/m/Y H:i', strtotime($order['Order_Date'])); ?></span>
                        </div>
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><p class="text-sm text-gray-500 mb-1">ชื่อ-นามสกุล</p><p class="font-medium"><?php echo htmlspecialchars($order['Name'] . ' ' . $order['Surname']); ?></p></div>
                            <div><p class="text-sm text-gray-500 mb-1">เบอร์โทรศัพท์</p><p class="font-medium"><?php echo htmlspecialchars($order['Tel']); ?></p></div>
                            <div><p class="text-sm text-gray-500 mb-1">อีเมล</p><p class="font-medium"><?php echo htmlspecialchars($order['Email']); ?></p></div>
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-500 mb-1">ที่อยู่จัดส่ง</p>
                                <p class="font-medium text-gray-800 leading-relaxed">
                                    <?php echo htmlspecialchars($order['House_no'] . " " . $order['Sub_district'] . " " . $order['District'] . " " . $order['Province'] . " " . $order['Postcode']); ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="font-bold text-gray-700 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                รายการสินค้า
                            </h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-500 border-b border-gray-100">
                                    <tr>
                                        <th class="px-6 py-3 font-medium">สินค้า</th>
                                        <th class="px-6 py-3 text-center font-medium">ราคาต่อหน่วย(บาท)</th>
                                        <th class="px-6 py-3 text-center font-medium">จำนวน(เล่ม)</th>
                                        <th class="px-6 py-3 text-right font-medium">รวม(บาท)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php
                                    $total_cal = 0;
                                    while ($item = mysqli_fetch_assoc($res_items)):
                                        $unit_price = ($item['Amount'] > 0) ? ($item['Total_Price'] / $item['Amount']) : 0;
                                        $total_cal += $item['Total_Price'];
                                    ?>
                                        <tr>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-10 h-14 bg-gray-100 rounded overflow-hidden flex-shrink-0 border">
                                                        <img src="uploads/<?php echo $item['Cover']; ?>" class="w-full h-full object-cover">
                                                    </div>
                                                    <div>
                                                        <p class="font-bold text-gray-800 line-clamp-1"><?php echo $item['Book_Name']; ?></p>
                                                        <p class="text-xs text-gray-400">ID: <?php echo str_pad($item['Book_ID'], 4, '0', STR_PAD_LEFT); ?></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-center"><?php echo number_format($unit_price, 2); ?></td>
                                            <td class="px-6 py-4 text-center"><?php echo $item['Amount']; ?></td>
                                            <td class="px-6 py-4 text-right font-bold"><?php echo number_format($item['Total_Price'], 2); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                                <tfoot class="bg-gray-50">
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-600">ราคารวมสุทธิ(บาท)</td>
                                        <td class="px-6 py-4 text-right font-black text-xl text-emerald-700"><?php echo number_format($order['Grand_Total'], 2); ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="w-full xl:w-80 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-6">
                        <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">จัดการคำสั่งซื้อ</h3>

                        <?php if ($order['Status'] == '0'): ?>
                            
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-center">
                                <div class="flex justify-center mb-2">
                                    <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <h4 class="font-bold text-red-700">ออเดอร์นี้ถูกยกเลิกแล้ว</h4>
                                <p class="text-xs text-red-500 mt-1">คืนสินค้าเข้าสต็อกเรียบร้อยแล้ว<br>ไม่สามารถแก้ไขสถานะได้อีก</p>
                            </div>

                        <?php else: ?>

                            <form method="POST" class="space-y-4" onsubmit="return checkStatus(this);">
                                <input type="hidden" name="Order_ID" value="<?php echo $order_id; ?>">

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">สถานะออเดอร์</label>
                                    <div class="relative">
                                        <select name="Status" id="statusSelect" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none appearance-none bg-white cursor-pointer hover:border-emerald-500 transition">
                                            
                                            <?php if ($order['Status'] == '3'): ?>
                                                
                                                <option value="" selected disabled hidden>*อนุมัติคำขอยกเลิกสินค้าหรือไม่*</option>
                                                
                                                <option value="0">อนุมัติ (เปลี่ยนเป็น ยกเลิกคำสั่งซื้อ)</option>
                                                <option value="1">ไม่อนุมัติ (เปลี่ยนเป็น กำลังตรวจสอบคำสั่งซื้อ)</option>

                                            <?php else: ?>
                                                
                                                <option value="1" <?php if ($order['Status'] == '1') echo 'selected'; ?>>🟡 กำลังตรวจสอบคำสั่งซื้อ</option>
                                                <option value="2" <?php if ($order['Status'] == '2') echo 'selected'; ?>>🟢 คำสั่งซื้อสำเร็จ</option>
                                                <option value="0" <?php if ($order['Status'] == '0') echo 'selected'; ?>>🔴 ยกเลิกคำสั่งซื้อ</option>
                                                
                                            <?php endif; ?>

                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" name="btn_update_status" class="w-full bg-emerald-600 text-white py-2.5 rounded-lg font-bold hover:bg-emerald-700 transition shadow-sm active:scale-95 transform">
                                    บันทึกสถานะ
                                </button>
                            </form>

                        <?php endif; ?>

                        <hr class="my-6 border-gray-100">

                        <div class="bg-red-50 p-4 rounded-lg border border-red-100">
                            <h4 class="text-sm font-bold text-red-800 mb-2">คำเตือน</h4>
                            <p class="text-xs text-red-600 mb-3">การลบคำสั่งซื้อจะทำให้ข้อมูลหายไปถาวร (ไม่เกี่ยวกับสต็อก)</p>
                            <button onclick="confirmDelete(<?php echo $order_id; ?>)" class="w-full bg-white border border-red-300 text-red-600 py-2 rounded-lg text-sm font-bold hover:bg-red-600 hover:text-white transition shadow-sm">
                                ลบคำสั่งซื้อนี้
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function checkStatus(form) {
            const statusSelect = document.getElementById('statusSelect');
            const status = statusSelect.value;
            
            // เช็คว่าเลือกค่าหรือยัง
            if (status === "") {
                alert('กรุณาเลือกสถานะการอนุมัติก่อนบันทึก');
                statusSelect.focus();
                return false;
            }

            if (status === '0') {
                return confirm('คำเตือนสำคัญ!\nคุณกำลังเลือกสถานะ "ยกเลิกคำสั่งซื้อ"\nสถานะนี้จะไม่สามารถแก้ไขกลับคืนได้อีก\nยืนยันที่จะทำรายการหรือไม่?');
            } else {
                return confirm('ยืนยันการบันทึกสถานะใช่หรือไม่?');
            }
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'ยืนยันการลบ?',
                text: "ข้อมูลนี้จะหายไปถาวร!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'ใช่, ลบเลย',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `admin_order_action.php?action=delete&id=${id}`;
                }
            })
        }
    </script>

</body>

</html>