<?php
$current_page = basename($_SERVER['PHP_SELF']);

function isActive($page, $current)
{
    return $page === $current ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-emerald-600 font-medium';
}

// ✅ แก้ไข Logic การนับ: แยกนับตามสถานะ 1 และ 3
$count_pending = 0; // สถานะ 1 (กำลังตรวจสอบคำสั่งซื้อ)
$count_cancel_req = 0; // สถานะ 3 (ขอยกเลิก)

if (isset($conn)) {
    // ใช้ Query เดียวแต่นับแยกเงื่อนไข (เพื่อความเร็ว)
    $sql_sidebar_count = "SELECT 
                            SUM(CASE WHEN Status = '1' THEN 1 ELSE 0 END) as pending,
                            SUM(CASE WHEN Status = '3' THEN 1 ELSE 0 END) as cancel_req
                          FROM orders";
    
    $res_sidebar_count = mysqli_query($conn, $sql_sidebar_count);
    $row_sidebar_count = mysqli_fetch_assoc($res_sidebar_count);
    
    $count_pending = $row_sidebar_count['pending'] ? $row_sidebar_count['pending'] : 0;
    $count_cancel_req = $row_sidebar_count['cancel_req'] ? $row_sidebar_count['cancel_req'] : 0;
}
?>

<style>
    @media (max-width: 768px) {
        main { padding-top: 80px !important; }
    }
</style>

<button onclick="toggleSidebar()" id="mobile-menu-btn" class="md:hidden fixed top-4 left-4 z-50 p-2.5 bg-white rounded-lg shadow-md text-gray-600 border border-gray-100 hover:text-emerald-600 active:scale-95 transition-transform">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
    </svg>
</button>

<div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-40 hidden transition-opacity opacity-0 md:hidden backdrop-blur-sm"></div>

<aside id="admin-sidebar" class="w-64 bg-white border-r border-gray-200 flex flex-col fixed inset-y-0 left-0 z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 shadow-2xl md:shadow-none h-full">

    <div class="h-16 flex items-center justify-between px-6 border-b border-gray-100 bg-white flex-shrink-0">
        <div class="flex items-center">
            <h1 class="text-xl font-bold text-gray-800 tracking-wider">BOOK<span class="text-emerald-600">STATION</span></h1>
            <span class="text-[10px] bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded ml-2">ADMIN</span>
        </div>
        <button onclick="toggleSidebar()" class="md:hidden text-gray-400 hover:text-red-500 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <nav class="flex-1 py-6 px-3 space-y-1 overflow-y-auto">
        <a href="admin_index.php" class="flex items-center px-4 py-3 text-sm rounded-lg transition-colors <?php echo isActive('admin_index.php', $current_page); ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            แดชบอร์ด
        </a>

        <p class="px-4 pt-6 pb-2 text-xs font-bold text-gray-400 uppercase tracking-wider">จัดการสินค้า</p>

        <a href="admin_add_book.php" class="flex items-center px-4 py-3 text-sm rounded-lg transition-colors <?php echo isActive('admin_add_book.php', $current_page); ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            เพิ่มสินค้าใหม่
        </a>

        <a href="admin_product_list.php" class="flex items-center px-4 py-3 text-sm rounded-lg transition-colors <?php echo isActive('admin_product_list.php', $current_page); ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            รายการสินค้าทั้งหมด
        </a>

        <p class="px-4 pt-6 pb-2 text-xs font-bold text-gray-400 uppercase tracking-wider">การขาย</p>

        <a href="admin_orders.php" class="flex items-center px-4 py-3 text-sm rounded-lg transition-colors <?php echo isActive('admin_orders.php', $current_page) ?: isActive('admin_order_details.php', $current_page); ?>">
            <div class="flex items-center justify-between w-full">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    ข้อมูลการสั่งซื้อ
                </div>
                
                <div class="flex items-center gap-1">
                    
                    <?php if ($count_pending > 0): ?>
                        <span class="bg-yellow-400 text-yellow-900 text-[10px] font-bold px-1.5 py-0.5 rounded shadow-sm" title="กำลังตรวจสอบคำสั่งซื้อ">
                            <?php echo $count_pending; ?>
                        </span>
                    <?php endif; ?>

                    <?php if ($count_cancel_req > 0): ?>
                        <span class="bg-orange-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded shadow-sm " title="คำขอยกเลิกคำสั้งซื้อ">
                            <?php echo $count_cancel_req; ?>
                        </span>
                    <?php endif; ?>

                </div>

            </div>
        </a>
    </nav>

    <div class="p-4 border-t border-gray-200 mt-auto">
        <a href="logout.php" class="flex items-center justify-center w-full px-4 py-3 text-sm font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            ออกจากระบบ
        </a>
    </div>
</aside>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('admin-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const btn = document.getElementById('mobile-menu-btn');
        const isClosed = sidebar.classList.contains('-translate-x-full');

        if (isClosed) {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            btn.classList.add('hidden');
            setTimeout(() => overlay.classList.remove('opacity-0'), 10);
        } else {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('opacity-0');
            btn.classList.remove('hidden');
            setTimeout(() => overlay.classList.add('hidden'), 300);
        }
    }
</script>