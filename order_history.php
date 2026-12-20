<?php
session_start();
require_once 'connect.php';

// เช็ค Login
if (!isset($_SESSION['customer_id'])) {
    header("location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

// --- 1. ตั้งค่า Pagination เบื้องต้น ---
$limit = 10; // จำนวนรายการต่อหน้า
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

// --- 2. ส่วนกรองสถานะ ---
$status_filter = "";
$where_sql = "WHERE o.Customer_ID = '$customer_id'";

if (isset($_GET['status']) && $_GET['status'] != "") {
    $status_filter = $_GET['status'];
    $status_safe = mysqli_real_escape_string($conn, $status_filter);
    $where_sql .= " AND o.Status = '$status_safe'";
}

// --- 3. หาจำนวนรายการทั้งหมด (เพื่อคำนวณหน้า) ---
$sql_count = "SELECT COUNT(*) as total FROM orders o $where_sql";
$res_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($res_count);
$total_items = $row_count['total'];
$total_pages = ceil($total_items / $limit);

// --- 4. ดึงข้อมูลจริง (เพิ่ม LIMIT) ---
$sql = "SELECT o.*, 
        (SELECT SUM(Amount) FROM order_detail WHERE Order_ID = o.Order_ID) as Total_Items 
        FROM orders o 
        $where_sql 
        ORDER BY o.Order_Date DESC 
        LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ประวัติการสั่งซื้อ - BookStation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php require_once 'header.php'; ?>
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }

        /* ซ่อนปุ่ม Spin (ลูกศรขึ้นลง) ใน Input type number */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <main class="flex-grow mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 w-full">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">ประวัติการสั่งซื้อ</h1>
                <p class="text-sm text-gray-500 mt-1">ทั้งหมด <?php echo $total_items; ?> รายการ (หน้า <?php echo $page; ?>/<?php echo ($total_pages > 0 ? $total_pages : 1); ?>)</p>
            </div>

            <form method="GET" class="w-full sm:w-auto">
                <input type="hidden" name="page" value="1">
                <div class="relative min-w-[200px]">
                    <select name="status" onchange="this.form.submit()" class="w-full appearance-none pl-4 pr-10 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#557251] focus:border-[#557251] outline-none text-sm shadow-sm bg-white font-medium cursor-pointer hover:border-gray-400 transition text-gray-700">
                        <option value="" <?php if ($status_filter == "") echo "selected"; ?>> สถานะทั้งหมด</option>
                        <option value="1" <?php if ($status_filter == "1") echo "selected"; ?> class="text-yellow-600">🟡 กำลังตรวจสอบคำสั่งซื้อ</option>
                        <option value="3" <?php if ($status_filter == "3") echo "selected"; ?> class="text-orange-600">🟠 คำขอยกเลิกกำลังรอการอนุมัติ</option>
                        <option value="2" <?php if ($status_filter == "2") echo "selected"; ?> class="text-green-600">🟢 คำสั่งซื้อสำเร็จ</option>
                        <option value="0" <?php if ($status_filter == "0") echo "selected"; ?> class="text-red-600">🔴 ยกเลิกคำสั่งซื้อ</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap text-left">
                        <thead class="bg-gray-100 text-gray-500 font-medium text-sm">
                            <tr>
                                <th class="px-6 py-4">เลขคำสั่งซื้อ</th>
                                <th class="px-6 py-4">วัน/เวลาสั่งซื้อ</th>
                                <th class="px-6 py-4 text-center">จำนวน(เล่ม)</th>
                                <th class="px-6 py-4 text-center">ราคารวมสุทธิ(บาท)</th>
                                <th class="px-6 py-4 text-center">สถานะ</th>
                                <th class="px-6 py-4 text-center">รายละเอียด</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php
                            while ($row = mysqli_fetch_assoc($result)) {

                                $status_color = "bg-gray-100 text-gray-600";
                                $status_text = "ไม่ทราบสถานะ";

                                if ($row['Status'] == '1') {
                                    $status_color = "bg-yellow-100 text-yellow-700";
                                    $status_text = "กำลังตรวจสอบคำสั่งซื้อ";
                                } elseif ($row['Status'] == '2') {
                                    $status_color = "bg-green-100 text-green-700";
                                    $status_text = "คำสั่งซื้อสำเร็จ";
                                } elseif ($row['Status'] == '0') {
                                    $status_color = "bg-red-100 text-red-700";
                                    $status_text = "ยกเลิกคำสั่งซื้อ";
                                } elseif ($row['Status'] == '3') {
                                    $status_color = "bg-orange-100 text-orange-700";
                                    $status_text = "คำขอยกเลิกกำลังรอการอนุมัติ";
                                }
                            ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        #<?php echo str_pad($row['Order_ID'], 5, '0', STR_PAD_LEFT); ?>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <?php echo date('d M Y H:i น.', strtotime($row['Order_Date'])); ?>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600 text-center">
                                        <?php echo number_format($row['Total_Items']); ?>
                                    </td>

                                    <td class="px-6 py-4 text-sm font-bold text-gray-900 text-center">
                                        <?php echo number_format($row['Grand_Total'], 2); ?>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo $status_color; ?>">
                                            <?php echo $status_text; ?>
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <a href="order_details.php?id=<?php echo $row['Order_ID']; ?>"
                                            class="inline-block px-4 py-2 bg-[#557251] text-white text-xs font-bold rounded-lg hover:bg-[#445b41] transition shadow-sm hover:shadow-md">
                                            ดูรายละเอียด
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-10 text-center flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">ไม่พบรายการคำสั่งซื้อ</h3>
                    <p class="text-gray-500 mb-6">คุณยังไม่มีคำสั่งซื้อในสถานะนี้ หรือยังไม่ได้สั่งสินค้า</p>
                    <a href="index.php" class="px-6 py-2.5 bg-[#557251] text-white rounded-full font-bold hover:bg-[#445b41] transition">ไปเลือกซื้อสินค้า</a>
                </div>
            <?php endif; ?>

        </div>

        <?php if ($total_pages > 1): ?>
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-6 select-none">

                <div class="flex items-center gap-1">
                    <?php
                    // เตรียม Query Params ให้ติดไปกับลิงก์
                    $query_params = "";
                    if ($status_filter != "") {
                        $query_params = "&status=" . urlencode($status_filter);
                    }

                    // คำนวณช่วงเลขหน้า
                    $range = 2;
                    $start_p = max(1, $page - $range);
                    $end_p = min($total_pages, $page + $range);

                    if ($end_p - $start_p < 4) {
                        if ($start_p == 1) {
                            $end_p = min($total_pages, 5);
                        } elseif ($end_p == $total_pages) {
                            $start_p = max(1, $total_pages - 4);
                        }
                    }
                    ?>

                    <a href="?page=1<?php echo $query_params; ?>"
                        class="p-2 rounded-full text-gray-400 hover:text-[#557251] hover:bg-emerald-50 transition <?php echo $page == 1 ? 'pointer-events-none opacity-30' : ''; ?>" title="หน้าแรก">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                        </svg>
                    </a>

                    <a href="?page=<?php echo max(1, $page - 1); ?><?php echo $query_params; ?>"
                        class="p-2 rounded-full text-gray-400 hover:text-[#557251] hover:bg-emerald-50 transition mr-2 <?php echo $page == 1 ? 'pointer-events-none opacity-30' : ''; ?>" title="ก่อนหน้า">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </a>

                    <?php for ($i = $start_p; $i <= $end_p; $i++): ?>
                        <a href="?page=<?php echo $i; ?><?php echo $query_params; ?>"
                            class="w-10 h-10 flex items-center justify-center rounded-full text-sm font-bold transition-all duration-200
                            <?php echo $i == $page
                                ? 'bg-[#557251] text-white shadow-md transform scale-105'
                                : 'text-gray-600 hover:bg-emerald-50 hover:text-[#557251]'; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>

                    <a href="?page=<?php echo min($total_pages, $page + 1); ?><?php echo $query_params; ?>"
                        class="p-2 rounded-full text-gray-400 hover:text-[#557251] hover:bg-emerald-50 transition ml-2 <?php echo $page == $total_pages ? 'pointer-events-none opacity-30' : ''; ?>" title="ถัดไป">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>

                    <a href="?page=<?php echo $total_pages; ?><?php echo $query_params; ?>"
                        class="p-2 rounded-full text-gray-400 hover:text-[#557251] hover:bg-emerald-50 transition <?php echo $page == $total_pages ? 'pointer-events-none opacity-30' : ''; ?>" title="หน้าสุดท้าย">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <div class="flex items-center border-l-2 pl-6 border-gray-100 h-8">
                    <form action="" method="GET" class="flex items-center gap-3">
                        <span class="text-sm text-gray-400 font-medium">Go to page</span>

                        <?php if ($status_filter != ""): ?>
                            <input type="hidden" name="status" value="<?php echo htmlspecialchars($status_filter); ?>">
                        <?php endif; ?>

                        <div class="relative">
                            <input type="number" name="page" min="1" max="<?php echo $total_pages; ?>"
                                class="w-16 pl-3 pr-2 py-1.5 border border-gray-200 rounded-lg text-center text-sm font-medium text-gray-700 focus:ring-2 focus:ring-[#557251] focus:border-[#557251] outline-none transition shadow-sm"
                                placeholder="<?php echo $page; ?>">
                        </div>
                    </form>
                </div>

            </div>
        <?php endif; ?>

    </main>

    <?php require_once 'footer.php'; ?>

</body>

</html>