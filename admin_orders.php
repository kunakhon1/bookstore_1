<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION['is_admin'])) {
    header('location: admin_login.php');
    exit();
}

// ==========================================
// 1. ส่วนรับค่าการค้นหาและกรอง
// ==========================================
$conditions = [];
$search_value = "";
$status_filter = "";

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search_value = $_GET['search'];
    $search = mysqli_real_escape_string($conn, $search_value);
    $conditions[] = "(o.Order_ID LIKE '%$search%' OR CONCAT(c.Name, ' ', c.Surname) LIKE '%$search%')";
}

if (isset($_GET['status']) && $_GET['status'] != "") {
    $status_filter = $_GET['status'];
    $status_safe = mysqli_real_escape_string($conn, $status_filter);
    $conditions[] = "o.Status = '$status_safe'";
}

$where_sql = "";
if (count($conditions) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $conditions);
}

// ==========================================
// 2. Logic การแบ่งหน้า (Pagination)
// ==========================================
$limit = 10; // จำนวนรายการต่อหน้า
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

// หาจำนวนรายการทั้งหมด
$sql_count = "SELECT COUNT(*) as total 
              FROM orders o 
              JOIN customer c ON o.Customer_ID = c.Customer_ID 
              $where_sql";
$res_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($res_count);
$total_records = $row_count['total'];
$total_pages = ceil($total_records / $limit);

// ==========================================
// 3. ดึงข้อมูลจริง
// ==========================================
$order_by_sql = "ORDER BY CASE 
                    WHEN o.Status = '1' THEN 1 
                    WHEN o.Status = '3' THEN 2 
                    ELSE 3 
                 END ASC, o.Order_Date DESC";

$sql = "SELECT o.*, CONCAT(c.Name, ' ', c.Surname) AS Customer_Name 
        FROM orders o 
        JOIN customer c ON o.Customer_ID = c.Customer_ID 
        $where_sql 
        $order_by_sql 
        LIMIT $start, $limit";

$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ข้อมูลการสั่งซื้อ - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }

        .strip-yellow {
            box-shadow: inset 6px 0 0 0 #F9F8F6 !important;
            background-color: #F9F8F6 !important;
        }

        .strip-green {
            box-shadow: inset 6px 0 0 0 #F9F8F6 !important;
            background-color: #F9F8F6 !important;
        }

        .strip-red {
            box-shadow: inset 6px 0 0 0 #F9F8F6 !important;
            background-color: #F9F8F6 !important;
        }

        .strip-orange {
            box-shadow: inset 6px 0 0 0 #F9F8F6 !important;
            background-color: #F9F8F6 !important;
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

<body class="bg-gray-50 min-h-screen text-gray-800 font-sans">

    <div class="flex min-h-screen">
        <?php require_once 'admin_sidebar.php'; ?>

        <main class="flex-1 md:ml-64 p-4 md:p-8">

            <div class="flex flex-col xl:flex-row justify-between items-start xl:items-center mb-6 gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                        ข้อมูลการสั่งซื้อ
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        จัดการสถานะและตรวจสอบรายละเอียดการสั่งซื้อ
                    </p>
                </div>

                <form method="GET" class="w-full xl:w-auto flex flex-col sm:flex-row gap-3">
                    <input type="hidden" name="page" value="1">

                    <div class="relative min-w-[180px]">
                        <select name="status" onchange="this.form.submit()" class="w-full appearance-none pl-4 pr-10 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none text-sm shadow-sm bg-white font-medium cursor-pointer">
                            <option value="" <?php if ($status_filter == "") echo "selected"; ?>>สถานะทั้งหมด</option>
                            <option value="1" <?php if ($status_filter == "1") echo "selected"; ?> class="text-yellow-600">🟡 กำลังตรวจสอบคำสั่งซื้อ</option>
                            <option value="3" <?php if ($status_filter == "3") echo "selected"; ?> class="text-orange-600">🟠 คำขอยกเลิกคำสั้งซื้อ</option>
                            <option value="2" <?php if ($status_filter == "2") echo "selected"; ?> class="text-green-600">🟢 คำสั่งซื้อสำเร็จ</option>
                            <option value="0" <?php if ($status_filter == "0") echo "selected"; ?> class="text-red-600">🔴 ยกเลิกคำสั่งซื้อ</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="relative w-full sm:w-64">
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search_value); ?>" placeholder="ค้นหา Order ID..." class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none text-sm shadow-sm">
                    </div>
                    <button type="submit" class="bg-gray-800 hover:bg-gray-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium shadow-sm whitespace-nowrap">ค้นหา</button>
                    <?php if ($search_value != "" || $status_filter != ""): ?>
                        <a href="admin_orders.php" class="bg-gray-200 hover:bg-gray-300 text-gray-600 px-4 py-2.5 rounded-lg text-sm font-medium flex items-center justify-center">ล้างค่า</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 font-semibold">รหัสคำสั่งซื้อ</th>
                            <th class="px-6 py-4 font-semibold">วัน/เวลาสั่งซื้อ</th>
                            <th class="px-6 py-4 font-semibold">ลูกค้า</th>
                            <th class="px-6 py-4 text-center font-semibold">ราคารวมสุทธิ(บาท)</th>
                            <th class="px-6 py-4 text-center font-semibold">สถานะ</th>
                            <th class="px-6 py-4 text-center font-semibold">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)):
                                $status_badge = "";
                                $row_class = "";

                                if ($row['Status'] == '1') {
                                    $row_class = "strip-yellow";
                                    $status_badge = "<span class='inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-yellow-200 text-yellow-800 border border-yellow-300'><span class='w-2 h-2 mr-1.5 bg-yellow-400 rounded-full animate-pulse'></span>กำลังตรวจสอบคำสั่งซื้อ</span>";
                                } elseif ($row['Status'] == '2') {
                                    $row_class = "strip-green";
                                    $status_badge = "<span class='inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-200 text-emerald-800 border border-emerald-300'><span class='w-2 h-2 mr-1.5 bg-emerald-500 rounded-full'></span>คำสั่งซื้อสำเร็จ</span>";
                                } elseif ($row['Status'] == '3') {
                                    $row_class = "strip-orange";
                                    $status_badge = "<span class='inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-orange-200 text-orange-900 border border-orange-300'><span class='w-2 h-2 mr-1.5 bg-orange-500 rounded-full animate-pulse'></span>คำขอยกเลิกคำสั้งซื้อ</span>";
                                } else {
                                    $row_class = "strip-red";
                                    $status_badge = "<span class='inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-200 text-red-800 border border-red-300'><span class='w-2 h-2 mr-1.5 bg-red-500 rounded-full'></span>ยกเลิกคำสั่งซื้อ</span>";
                                }
                            ?>
                                <tr class="hover:shadow-md transition duration-200 <?php echo $row_class; ?>">
                                    <td class="px-6 py-5 font-bold text-gray-700">#<?php echo str_pad($row['Order_ID'], 5, '0', STR_PAD_LEFT); ?></td>
                                    <td class="px-6 py-5 text-gray-600"><?php echo date('d/m/Y H:i', strtotime($row['Order_Date'])); ?></td>
                                    <td class="px-6 py-5 font-medium text-gray-700"><?php echo htmlspecialchars($row['Customer_Name']); ?></td>
                                    <td class="px-6 py-5 text-center font-bold text-emerald-700"><?php echo number_format($row['Grand_Total'], 2); ?></td>
                                    <td class="px-6 py-5 text-center"><?php echo $status_badge; ?></td>
                                    <td class="px-6 py-5 text-center space-x-2">
                                        <a href="admin_order_details.php?id=<?php echo $row['Order_ID']; ?>"
                                            class="inline-flex items-center bg-white border border-gray-300 text-gray-700 hover:text-emerald-600 hover:border-emerald-500 px-3 py-1.5 rounded-lg transition text-xs font-bold shadow-sm">
                                            รายละเอียด
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-12 text-gray-400">
                                    <p>ไม่พบรายการสั่งซื้อ</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($total_pages > 1): ?>
                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-6 select-none pb-8">

                    <div class="flex items-center gap-1">
                        <?php
                        // เตรียมตัวแปร Search และ Status ให้ติดไปกับ Link
                        $query_params = "";
                        if (!empty($search_value)) {
                            $query_params .= "&search=" . urlencode($search_value);
                        }
                        if ($status_filter !== "") {
                            $query_params .= "&status=" . urlencode($status_filter);
                        }

                        // คำนวณช่วงเลขหน้า (แสดงหน้าปัจจุบัน +/- 2 หน้า)
                        $range = 2;
                        $start_p = max(1, $page - $range);
                        $end_p = min($total_pages, $page + $range);

                        // ปรับจูนให้แสดงเลขอย่างน้อย 5 ตัวเสมอ (ถ้ามีถึง)
                        if ($end_p - $start_p < 4) {
                            if ($start_p == 1) {
                                $end_p = min($total_pages, 5);
                            } elseif ($end_p == $total_pages) {
                                $start_p = max(1, $total_pages - 4);
                            }
                        }
                        ?>

                        <a href="?page=1<?php echo $query_params; ?>"
                            class="p-2 rounded-full text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition <?php echo $page == 1 ? 'pointer-events-none opacity-30' : ''; ?>" title="หน้าแรก">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                            </svg>
                        </a>

                        <a href="?page=<?php echo max(1, $page - 1); ?><?php echo $query_params; ?>"
                            class="p-2 rounded-full text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition mr-2 <?php echo $page == 1 ? 'pointer-events-none opacity-30' : ''; ?>" title="ก่อนหน้า">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </a>

                        <?php for ($i = $start_p; $i <= $end_p; $i++): ?>
                            <a href="?page=<?php echo $i; ?><?php echo $query_params; ?>"
                                class="w-10 h-10 flex items-center justify-center rounded-full text-sm font-bold transition-all duration-200
                               <?php echo $i == $page
                                    ? 'bg-emerald-500 text-white shadow-md transform scale-105'
                                    : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-600'; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <a href="?page=<?php echo min($total_pages, $page + 1); ?><?php echo $query_params; ?>"
                            class="p-2 rounded-full text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition ml-2 <?php echo $page == $total_pages ? 'pointer-events-none opacity-30' : ''; ?>" title="ถัดไป">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>

                        <a href="?page=<?php echo $total_pages; ?><?php echo $query_params; ?>"
                            class="p-2 rounded-full text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition <?php echo $page == $total_pages ? 'pointer-events-none opacity-30' : ''; ?>" title="หน้าสุดท้าย">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>

                    <div class="flex items-center border-l-2 pl-6 border-gray-100 h-8">
                        <form action="" method="GET" class="flex items-center gap-3">
                            <span class="text-sm text-gray-400 font-medium">Go to page</span>

                            <?php if (!empty($search_value)): ?>
                                <input type="hidden" name="search" value="<?php echo htmlspecialchars($search_value); ?>">
                            <?php endif; ?>
                            <?php if ($status_filter !== ""): ?>
                                <input type="hidden" name="status" value="<?php echo htmlspecialchars($status_filter); ?>">
                            <?php endif; ?>

                            <div class="relative">
                                <input type="number" name="page" min="1" max="<?php echo $total_pages; ?>"
                                    class="w-16 pl-3 pr-2 py-1.5 border border-gray-200 rounded-lg text-center text-sm font-medium text-gray-700 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition shadow-sm"
                                    placeholder="<?php echo $page; ?>">
                            </div>
                        </form>
                    </div>

                </div>

                <div class="text-center text-xs text-gray-400 mb-8">
                    หน้า <?php echo $page; ?> จาก <?php echo $total_pages; ?> (ทั้งหมด <?php echo number_format($total_records); ?> รายการ)
                </div>
            <?php endif; ?>

        </main>
    </div>
</body>

</html>