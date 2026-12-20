<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION['is_admin'])) {
    header('location: admin_login.php');
    exit();
}

// ค้นหา
$where_sql = "";
$search_query = ""; // ตัวแปรสำหรับเก็บค่าค้นหาเพื่อใช้ใน HTML
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where_sql = "WHERE Book_Name LIKE '%$search%' OR Author LIKE '%$search%' OR Book_ID LIKE '%$search%'";
    $search_query = htmlspecialchars($_GET['search']);
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

// นับจำนวนทั้งหมด
$sql_count = "SELECT COUNT(*) as total FROM book $where_sql";
$res_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($res_count);
$total_items = $row_count['total'];
$total_pages = ceil($total_items / $limit);

// ดึงข้อมูล + ราคาล่าสุด + รายละเอียด (เพื่อเช็ค Draft)
$sql = "SELECT b.*, c.Catagory_Name,
        (SELECT Price FROM history_price WHERE Book_ID = b.Book_ID ORDER BY Status_date DESC LIMIT 1) AS Price
        FROM book b 
        LEFT JOIN catagory c ON b.Catagory_ID = c.Catagory_ID 
        $where_sql 
        ORDER BY b.Book_ID DESC LIMIT $start, $limit";

$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>รายการสินค้าทั้งหมด - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

<body class="bg-gray-50 min-h-screen text-gray-800 font-sans">

    <div class="flex min-h-screen">
        <?php require_once 'admin_sidebar.php'; ?>

        <main class="flex-1 md:ml-64 p-8">
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">สำเร็จ!</strong>
                    <span class="block sm:inline">อัปเดตสถานะสินค้าเรียบร้อยแล้ว</span>
                </div>
            <?php endif; ?>

            <div class="flex flex-col sm:flex-row justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">รายการสินค้าทั้งหมด</h1>
                    <p class="text-sm text-gray-500">จัดการข้อมูลหนังสือ คลังสินค้า และสถานะการขาย</p>
                </div>
                <div class="flex gap-2">
                    <form method="GET" class="flex gap-2">
                        <input type="text" name="search" placeholder="ค้นหาชื่อหนังสือ, รหัส..." value="<?php echo $search_query; ?>" class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none text-sm">
                        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700 text-sm">ค้นหา</button>
                    </form>
                    <a href="admin_add_book.php" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 text-sm font-bold flex items-center gap-2">
                        + เพิ่มสินค้า
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4">สินค้า</th>
                            <th class="px-6 py-4 text-center">สถานะ(แสดง/ไม่แสดง)</th>
                            <th class="px-6 py-4 text-center">ราคา(บาท)</th>
                            <th class="px-6 py-4 text-center">คงเหลือ(เล่ม)</th>
                            <th class="px-6 py-4 text-right">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)):
                                // ตรวจสอบสถานะจากคำว่า [DRAFT]
                                $is_draft = (strpos($row['Detail'], '[DRAFT]') !== false);
                            ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-16 bg-gray-100 rounded overflow-hidden flex-shrink-0 border border-gray-200 relative">
                                                <img src="uploads/<?php echo $row['Cover']; ?>" class="w-full h-full object-cover <?php echo $is_draft ? 'opacity-50 grayscale' : ''; ?>">
                                                <?php if ($is_draft): ?>
                                                    <div class="absolute inset-0 flex items-center justify-center bg-black/10">
                                                        <span class="text-[8px] font-bold text-white bg-black/50 px-1 rounded">DRAFT</span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-800 line-clamp-1"><?php echo $row['Book_Name']; ?></p>
                                                <p class="text-xs text-gray-500">ID: <?php echo str_pad($row['Book_ID'], 4, '0', STR_PAD_LEFT); ?></p>
                                                <p class="text-xs text-gray-400 mt-0.5"><?php echo $row['Catagory_Name']; ?></p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center">
                                            <label class="relative inline-flex items-center cursor-pointer">
                                                <input type="checkbox" class="sr-only peer"
                                                    <?php echo !$is_draft ? 'checked' : ''; ?>
                                                    onchange="window.location.href='admin_toggle_publish.php?id=<?php echo $row['Book_ID']; ?>'">

                                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>

                                            </label>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-center font-medium">
                                        <?php echo number_format($row['Price'] ?? 0, 2); ?>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold <?php echo $row['Stock_Remain'] < 10 ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600'; ?>">
                                            <?php echo $row['Stock_Remain']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        <a href="admin_edit_book.php?id=<?php echo $row['Book_ID']; ?>" class="text-blue-600 hover:text-blue-800 font-medium">แก้ไข</a>
                                        <a href="admin_delete_book.php?id=<?php echo $row['Book_ID']; ?>"
                                            class="text-red-500 hover:text-red-700 font-medium"
                                            onclick="return confirm('ยืนยันการลบสินค้า?\n\nข้อมูลจะหายไปถาวร!');">ลบ</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-400">ไม่พบข้อมูลสินค้า</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($total_pages > 1): ?>
                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-6 select-none pb-8">

                    <div class="flex items-center gap-1">
                        <?php
                        // เตรียมตัวแปร Search ให้ติดไปกับ Link
                        $query_params = $search_query ? "&search=$search_query" : '';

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

                            <?php if (!empty($search_query)): ?>
                                <input type="hidden" name="search" value="<?php echo $search_query; ?>">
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
                    หน้า <?php echo $page; ?> จาก <?php echo $total_pages; ?> (ทั้งหมด <?php echo number_format($total_items); ?> รายการ)
                </div>
            <?php endif; ?>

        </main>
    </div>
</body>

</html>