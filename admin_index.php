<?php
session_start();
require_once 'connect.php';

// เช็คสิทธิ์ Admin
if (!isset($_SESSION['is_admin'])) {
    header('location: admin_login.php');
    exit();
}

// --- ส่วนดึงข้อมูล (PHP Logic) ---

function getCount($conn, $table) {
    $sql = "SELECT COUNT(*) as total FROM $table";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($res);
    return $row['total'];
}

// 1. ตัวเลขสรุป
$total_books = getCount($conn, 'book');
$total_customers = getCount($conn, 'customer');
$total_orders = getCount($conn, 'orders');

// 2. คำสั่งซื้อล่าสุด
$sql_recent = "SELECT o.*, CONCAT(c.Name, ' ', c.Surname) AS Customer_Name 
               FROM orders o 
               JOIN customer c ON o.Customer_ID = c.Customer_ID 
               ORDER BY o.Order_Date DESC LIMIT 5";
$res_recent = mysqli_query($conn, $sql_recent);

// 3. สินค้าขายดี Top 5
$sql_bestseller = "SELECT b.Book_Name, b.Cover, SUM(od.Amount) as sold 
                   FROM order_detail od 
                   JOIN book b ON od.Book_ID = b.Book_ID 
                   JOIN orders o ON od.Order_ID = o.Order_ID
                   WHERE o.Status != '0' 
                   GROUP BY od.Book_ID 
                   ORDER BY sold DESC LIMIT 5";
$res_bestseller = mysqli_query($conn, $sql_bestseller);

// 4. สินค้าใกล้หมด
$sql_lowstock = "SELECT Book_Name, Stock_Remain FROM book 
                 WHERE Stock_Remain < 10 
                 ORDER BY Stock_Remain ASC LIMIT 100";
$res_lowstock = mysqli_query($conn, $sql_lowstock);

// ==================================================================================
// 5. ส่วนจัดการกราฟ
// ==================================================================================
$range = isset($_GET['range']) ? $_GET['range'] : 'day'; 
$chart_labels = [];
$chart_data = [];
$chart_title = "";

if ($range == 'month') {
    $chart_title = "ยอดขายรายเดือน (ปี " . (date('Y') + 543) . ")";
    $thai_months = [1=>'ม.ค.', 2=>'ก.พ.', 3=>'มี.ค.', 4=>'เม.ย.', 5=>'พ.ค.', 6=>'มิ.ย.', 7=>'ก.ค.', 8=>'ส.ค.', 9=>'ก.ย.', 10=>'ต.ค.', 11=>'พ.ย.', 12=>'ธ.ค.'];
    $monthly_data = array_fill(1, 12, 0);
    $sql_chart = "SELECT MONTH(Order_Date) as m, SUM(Grand_Total) as total FROM orders WHERE Status != '0' AND YEAR(Order_Date) = YEAR(CURDATE()) GROUP BY m";
    $res_chart = mysqli_query($conn, $sql_chart);
    while($row = mysqli_fetch_assoc($res_chart)) { $monthly_data[$row['m']] = $row['total']; }
    foreach ($monthly_data as $m => $total) { $chart_labels[] = $thai_months[$m]; $chart_data[] = $total; }

} elseif ($range == 'year') {
    $chart_title = "ยอดขายรายปี (5 ปีย้อนหลัง)";
    $current_year = date('Y');
    $yearly_data = [];
    for ($i = 4; $i >= 0; $i--) { $y = $current_year - $i; $yearly_data[$y] = 0; }
    $sql_chart = "SELECT YEAR(Order_Date) as y, SUM(Grand_Total) as total FROM orders WHERE Status != '0' AND YEAR(Order_Date) >= ($current_year - 4) GROUP BY y";
    $res_chart = mysqli_query($conn, $sql_chart);
    while($row = mysqli_fetch_assoc($res_chart)) { if(isset($yearly_data[$row['y']])) { $yearly_data[$row['y']] = $row['total']; } }
    foreach ($yearly_data as $y => $total) { $chart_labels[] = ($y + 543); $chart_data[] = $total; }

} else {
    $chart_title = "แนวโน้มรายได้ (7 วันล่าสุด)";
    $raw_dates = [];
    for ($i = 6; $i >= 0; $i--) { $d = date('Y-m-d', strtotime("-$i days")); $raw_dates[$d] = 0; }
    $sql_chart = "SELECT DATE(Order_Date) as order_date, SUM(Grand_Total) as daily_total FROM orders WHERE Status != '0' AND Order_Date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY DATE(Order_Date)";
    $res_chart = mysqli_query($conn, $sql_chart);
    while($row_c = mysqli_fetch_assoc($res_chart)) { $db_date = $row_c['order_date']; if (isset($raw_dates[$db_date])) { $raw_dates[$db_date] = $row_c['daily_total']; } }
    foreach ($raw_dates as $date => $total) { $chart_labels[] = date('d/m', strtotime($date)); $chart_data[] = $total; }
}

// ✅ 6. ข้อมูลกราฟวงกลม (แก้ไขให้รับ Status 3)
$sql_status_pie = "SELECT Status, COUNT(*) as count FROM orders GROUP BY Status";
$res_pie = mysqli_query($conn, $sql_status_pie);
$pie_data = [0, 0, 0, 0]; // เตรียมช่องว่างไว้ 4 ช่อง (0, 1, 2, 3)
while($row_p = mysqli_fetch_assoc($res_pie)) {
    if($row_p['Status'] == '0') $pie_data[0] = $row_p['count'];
    if($row_p['Status'] == '1') $pie_data[1] = $row_p['count'];
    if($row_p['Status'] == '2') $pie_data[2] = $row_p['count'];
    if($row_p['Status'] == '3') $pie_data[3] = $row_p['count']; // เก็บยอดขอยกเลิก
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard - BookStation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Sarabun', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen text-gray-800 font-sans">

    <div class="flex min-h-screen">
        <?php require_once 'admin_sidebar.php'; ?>

        <main class="flex-1 md:ml-64 p-8">

            <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">แดชบอร์ด</h2>
                    <p class="text-sm text-gray-500 mt-1">ภาพรวมของร้านหนังสือ BookStation</p>
                </div>
                <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-full shadow-sm border border-gray-100">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                    <span class="text-sm font-medium text-gray-600">สถานะระบบ: ปกติ</span>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                
                <div class="bg-blue-200 p-6 rounded-xl shadow-sm border border-blue-100 hover:shadow-md transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm ">คำสั่งซื้อทั้งหมด(คำสั่งซื้อ)</p>
                            <h3 class="text-3xl font-bold mt-2"><?php echo number_format($total_orders); ?></h3>
                        </div>
                        <div class="p-3 bg-white text-blue-600 rounded-lg shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="bg-emerald-200 p-6 rounded-xl shadow-sm border border-emerald-100 hover:shadow-md transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm ">หนังสือในคลัง(รายการ)</p>
                            <h3 class="text-3xl font-bold mt-2"><?php echo number_format($total_books); ?></h3>
                        </div>
                        <div class="p-3 bg-white text-emerald-600 rounded-lg shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="bg-purple-200 p-6 rounded-xl shadow-sm border border-purple-100 hover:shadow-md transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm ">สมาชิก(คน)</p>
                            <h3 class="text-3xl font-bold mt-2"><?php echo number_format($total_customers); ?></h3>
                        </div>
                        <div class="p-3 bg-white text-purple-600 rounded-lg shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                
                <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                        <div class="flex flex-col">
                            <h3 class="font-bold text-gray-700 text-lg"><?php echo $chart_title; ?></h3>
                            <span class="text-xs text-gray-400">แสดงแนวโน้มรายได้ (บาท)</span>
                        </div>
                        
                        <div class="flex bg-gray-100 p-1 rounded-lg">
                            <a href="?range=day" class="px-4 py-1.5 rounded-md text-xs font-bold transition <?php echo $range == 'day' ? 'bg-white text-emerald-600 shadow-sm' : 'text-gray-500 hover:bg-gray-200'; ?>">
                                รายวัน
                            </a>
                            <a href="?range=month" class="px-4 py-1.5 rounded-md text-xs font-bold transition <?php echo $range == 'month' ? 'bg-white text-emerald-600 shadow-sm' : 'text-gray-500 hover:bg-gray-200'; ?>">
                                รายเดือน
                            </a>
                            <a href="?range=year" class="px-4 py-1.5 rounded-md text-xs font-bold transition <?php echo $range == 'year' ? 'bg-white text-emerald-600 shadow-sm' : 'text-gray-500 hover:bg-gray-200'; ?>">
                                รายปี
                            </a>
                        </div>
                    </div>

                    <div class="w-full h-80">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center">
                    <h3 class="font-bold text-gray-700 mb-4 self-start">สัดส่วนสถานะคำสั่งซื้อ</h3>
                    <div class="w-full h-64">
                         <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                            <h3 class="font-bold text-gray-700"> คำสั่งซื้อล่าสุด</h3>
                            <a href="admin_orders.php" class="text-sm text-emerald-600 hover:underline font-medium">ดูทั้งหมด &rarr;</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-500 font-medium">
                                    <tr>
                                        <th class="px-6 py-3">Order ID</th>
                                        <th class="px-6 py-3">ลูกค้า</th>
                                        <th class="px-6 py-3 text-right">ยอดรวม(บาท)</th>
                                        <th class="px-6 py-3 text-center">สถานะ</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php if (mysqli_num_rows($res_recent) > 0): ?>
                                        <?php while ($row = mysqli_fetch_assoc($res_recent)):
                                            $status_badge = "";
                                            if ($row['Status'] == '1') $status_badge = "<span class='bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-bold'>กำลังตรวจสอบคำสั่งซื้อ</span>";
                                            elseif ($row['Status'] == '2') $status_badge = "<span class='bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-bold'>คำสั่งซื้อสำเร็จ</span>";
                                            elseif ($row['Status'] == '3') $status_badge = "<span class='bg-orange-100 text-orange-700 px-2 py-1 rounded-full text-xs font-bold'>คำขอยกเลิกคำสั้งซื้อ</span>";
                                            else $status_badge = "<span class='bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-bold'>ยกเลิกคำสั่งซื้อ</span>";
                                        ?>
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="px-6 py-3 font-medium text-emerald-600">#<?php echo str_pad($row['Order_ID'], 5, '0', STR_PAD_LEFT); ?></td>
                                                <td class="px-6 py-3"><?php echo htmlspecialchars($row['Customer_Name']); ?></td>
                                                <td class="px-6 py-3 text-right font-bold"><?php echo number_format($row['Grand_Total']); ?></td>
                                                <td class="px-6 py-3 text-center"><?php echo $status_badge; ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="px-6 py-8 text-center text-gray-400">ยังไม่มีคำสั่งซื้อเข้ามา</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-emerald-50/30">
                            <h3 class="font-bold text-gray-700 flex items-center gap-2">
                                สินค้าขายดี (Top 5)
                            </h3>
                        </div>
                        <ul class="divide-y divide-gray-100">
                            <?php if (mysqli_num_rows($res_bestseller) > 0): ?>
                                <?php while ($book = mysqli_fetch_assoc($res_bestseller)): ?>
                                    <li class="px-6 py-3 flex items-center gap-3 hover:bg-gray-50">
                                        <div class="w-10 h-14 bg-gray-200 rounded overflow-hidden flex-shrink-0 border border-gray-200">
                                            <img src="uploads/<?php echo $book['Cover']; ?>" class="w-full h-full object-cover">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-800 truncate"><?php echo $book['Book_Name']; ?></p>
                                            <p class="text-xs text-gray-500">ขายแล้ว <span class="font-bold text-emerald-600"><?php echo $book['sold']; ?></span> เล่ม</p>
                                        </div>
                                    </li>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <li class="px-6 py-6 text-center text-sm text-gray-400">ยังไม่มีข้อมูลการขาย</li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-red-50/50 flex justify-between items-center sticky top-0 bg-opacity-95 backdrop-blur-sm z-10">
                            <h3 class="font-bold text-red-700 flex items-center gap-2">
                                สินค้าใกล้หมด (< 10)
                            </h3>
                        </div>
                        
                        <div class="max-h-[300px] overflow-y-auto custom-scrollbar">
                            <ul class="divide-y divide-gray-100">
                                <?php if (mysqli_num_rows($res_lowstock) > 0): ?>
                                    <?php while ($book = mysqli_fetch_assoc($res_lowstock)): ?>
                                        <li class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                                            <span class="text-sm text-gray-700 truncate w-2/3"><?php echo $book['Book_Name']; ?></span>
                                            <span class="px-2 py-0.5 rounded bg-red-100 text-red-600 text-xs font-bold whitespace-nowrap">เหลือ <?php echo $book['Stock_Remain']; ?> เล่ม</span>
                                        </li>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <li class="px-6 py-6 text-center text-sm text-green-500 flex flex-col items-center gap-2">
                                        <svg class="w-8 h-8 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        สต็อกสินค้าปกติทุกรายการ
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const gradient = revenueCtx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(16, 185, 129, 0.4)');
        gradient.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [{
                    label: 'ยอดขาย (บาท)',
                    data: <?php echo json_encode($chart_data); ?>,
                    borderColor: '#10b981',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#10b981',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' ยอดขาย: ' + context.parsed.y.toLocaleString() + ' บาท';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [2, 4], color: '#f3f4f6' },
                        ticks: { callback: function(value) { return '' + value; } }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // ✅ อัปเดต Pie Chart รวมสถานะ 3 เข้าไปด้วย
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['ยกเลิกคำสั่งซื้อ', 'กำลังตรวจสอบคำสั่งซื้อ', 'คำสั่งซื้อสำเร็จ', 'คำขอยกเลิกคำสั้งซื้อ'],
                datasets: [{
                    data: <?php echo json_encode($pie_data); ?>,
                    backgroundColor: ['#ef4444', '#facc15', '#10b981', '#f97316'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 20 }
                    }
                },
                cutout: '70%'
            }
        });
    </script>
</body>
</html>