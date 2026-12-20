<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION['customer_id']) || !isset($_GET['id'])) {
    header("location: order_history.php");
    exit();
}

$order_id = mysqli_real_escape_string($conn, $_GET['id']);
$customer_id = $_SESSION['customer_id'];

// ==================================================================
// ✅ ส่วน Logic ขอยกเลิก (เพิ่มใหม่)
// ==================================================================
if (isset($_POST['request_cancel'])) {
    // 🔒 ล็อคความปลอดภัย: อัปเดตได้เฉพาะถ้าสถานะเดิมคือ '1' (กำลังตรวจสอบคำสั่งซื้อ) เท่านั้น
    $sql_cancel = "UPDATE orders SET Status = '3' WHERE Order_ID = '$order_id' AND Status = '1'";
    
    if (mysqli_query($conn, $sql_cancel)) {
        if (mysqli_affected_rows($conn) > 0) {
            echo "<script>
                    alert('ส่งคำขอยกเลิกเรียบร้อยแล้ว กรุณารอแอดมินอนุมัติ'); 
                    window.location='order_details.php?id=$order_id';
                  </script>";
        } else {
            // กรณีสถานะเปลี่ยนไปก่อนหน้านั้นแล้ว (เช่น แอดมินเพิ่งกดยืนยันไป)
            echo "<script>
                    alert('ไม่สามารถยกเลิกได้ (สถานะอาจเปลี่ยนไปแล้ว)'); 
                    window.location='order_details.php?id=$order_id';
                  </script>";
        }
    }
}
// ==================================================================

// 1. ดึงข้อมูลหัวบิล
$sql_head = "SELECT * FROM orders WHERE Order_ID = '$order_id' AND Customer_ID = '$customer_id'";
$res_head = mysqli_query($conn, $sql_head);
$order = mysqli_fetch_assoc($res_head);

if (!$order) {
    echo "<script>alert('ไม่พบคำสั่งซื้อ'); window.location='order_history.php';</script>";
    exit();
}

// 2. ดึงรายการสินค้า
$sql_items = "SELECT od.*, b.Book_Name, b.Cover 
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
    <title>รายละเอียดคำสั่งซื้อ #<?php echo $order_id; ?> - BookStation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php require_once 'header.php'; ?>
    <style>
        body { font-family: 'Sarabun', sans-serif; }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    

    <main class="flex-grow mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 w-full">

        <a href="order_history.php" class="inline-flex items-center text-gray-500 hover:text-[#557251] mb-6 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            ย้อนกลับไปหน้าประวัติ
        </a>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden relative">

            <div class="p-8 border-b border-gray-100 bg-gray-50 flex justify-between items-start">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">คำสั่งซื้อ #<?php echo str_pad($order['Order_ID'], 5, '0', STR_PAD_LEFT); ?></h1>
                    <p class="text-sm text-gray-500">สั่งซื้อเมื่อ: <?php echo date('d F Y H:i', strtotime($order['Order_Date'])); ?></p>
                </div>
                <div class="text-right">
                    <?php
                    // ✅ แก้ไข: เพิ่มการแสดงผลสถานะ 3
                    $status_class = "bg-gray-200 text-gray-700";
                    $status_text = "ไม่ทราบสถานะ";

                    if ($order['Status'] == '1') {
                        $status_class = "bg-yellow-100 text-yellow-800";
                        $status_text = "กำลังตรวจสอบคำสั่งซื้อ";
                    } elseif ($order['Status'] == '2') {
                        $status_class = "bg-green-100 text-green-800";
                        $status_text = "คำสั่งซื้อสำเร็จ";
                    } elseif ($order['Status'] == '0') {
                        $status_class = "bg-red-100 text-red-800";
                        $status_text = "ยกเลิกคำสั่งซื้อ";
                    } elseif ($order['Status'] == '3') { 
                        // สถานะใหม่
                        $status_class = "bg-orange-100 text-orange-800 border border-orange-200";
                        $status_text = "คำขอยกเลิกกำลังรอการอนุมัติ";
                    }
                    ?>
                    <span class="px-4 py-2 rounded-lg text-sm font-bold <?php echo $status_class; ?>">
                        <?php echo $status_text; ?>
                    </span>
                    
                    <?php if($order['Status'] == '3'): ?>
                        <p class="text-xs text-orange-500 mt-2">กำลังรอเจ้าหน้าที่ยืนยัน...</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="p-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4">รายการสินค้า</h3>
                <div class="space-y-4">
                    <?php
                    $total_cal = 0;
                    while ($item = mysqli_fetch_assoc($res_items)) {
                        $amount = $item['Amount'];
                        $line_total = $item['Total_Price'];
                        $unit_price = ($amount > 0) ? ($line_total / $amount) : 0;
                        $total_cal += $line_total;
                    ?>
                        <div class="flex items-center gap-4 py-3 border-b border-gray-50 last:border-0">
                            <div class="w-16 h-24 flex-shrink-0 bg-gray-100 rounded-md overflow-hidden border border-gray-200">
                                <img src="uploads/<?php echo $item['Cover']; ?>" alt="" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-900"><?php echo $item['Book_Name']; ?></h4>
                                <p class="text-sm text-gray-500">รหัสสินค้า: <?php echo str_pad($item['Book_ID'], 4, '0', STR_PAD_LEFT); ?></p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">
                                    <?php echo number_format($unit_price, 2); ?> x <?php echo $amount; ?>
                                </p>
                                <p class="font-bold text-gray-900"><?php echo number_format($line_total, 2); ?></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <div class="bg-gray-50 p-8 border-t border-gray-100">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-gray-600">ยอดรวมสินค้า</span>
                    <span class="font-medium"><?php echo number_format($total_cal, 2); ?></span>
                </div>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-600">ค่าจัดส่ง</span>
                    <span class="font-medium text-green-600">ฟรี</span>
                </div>
                <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                    <span class="text-xl font-bold text-gray-900">ราคารวมสุทธิ</span>
                    <span class="text-2xl font-bold text-[#557251]"><?php echo number_format($order['Grand_Total'], 2); ?> บาท</span>
                </div>

                <?php if ($order['Status'] == '1'): ?>
                    <div class="mt-8 border-t border-gray-200 pt-6 text-right">
                        <form method="POST" onsubmit="return confirm('คำเตือน: คุณต้องการแจ้งขอยกเลิกคำสั่งซื้อนี้ใช่หรือไม่?');">
                            <button type="submit" name="request_cancel" class="text-sm text-red-500 hover:text-red-700 font-bold underline transition cursor-pointer">
                                แจ้งขอยกเลิกคำสั่งซื้อ
                            </button>
                        </form>
                        <p class="text-xs text-gray-400 mt-2">หมายเหตุ: การยกเลิกจะต้องรอการอนุมัติจากผู้ดูแลระบบก่อน</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </main>

    <?php require_once 'footer.php'; ?>

</body>
</html>