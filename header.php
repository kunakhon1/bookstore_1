<?php
if (session_status() == PHP_SESSION_NONE) session_start();
require_once 'connect.php';

// 1. คำนวณจำนวนสินค้าทั้งหมดในตะกร้า
$cart_qty = 0;
if (isset($_SESSION['customer_id'])) {
    $cid = $_SESSION['customer_id'];
    $sql_qty = "SELECT SUM(cd.Quantity) as total 
                FROM cart_detail cd 
                JOIN cart c ON cd.Cart_ID = c.Cart_ID 
                WHERE c.Customer_ID = '$cid'";
    $res_qty = mysqli_query($conn, $sql_qty);
    $row_qty = mysqli_fetch_assoc($res_qty);
    $cart_qty = $row_qty['total'] ? $row_qty['total'] : 0;
}
?>
<link rel="icon" type="image/png" href="./img/logo4.png">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .fly-img {
        position: fixed;
        z-index: 9999;
        width: 50px;
        height: 75px;
        object-fit: cover;
        border-radius: 50%;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
        pointer-events: none;
        transition: all 0.8s cubic-bezier(0.19, 1, 0.22, 1);
    }
</style>

<header class="bg-[#557251] text-white shadow-lg sticky top-0 z-50 w-full">
    <nav class="mx-auto max-w-7xl grid grid-cols-2 md:grid-cols-12 items-center px-4 py-4 lg:px-8 gap-4 relative">

        <div class="col-span-1 md:col-span-3 flex items-center justify-start">
            <a href="index.php" class="flex items-center gap-2 group">
                <img src="./img/logo.png"
                    alt="BookClub Logo"
                    class="h-20 w-auto object-contain group-hover:scale-105 transition-transform duration-200">
            </a>
        </div>

        <div class="col-span-2 md:col-span-6 relative order-last md:order-none mt-2 md:mt-0">
            <div class="w-full max-w-lg mx-auto relative">
                <form action="search.php" method="GET" autocomplete="off" class="relative w-full">
                    <input type="text" id="search-input" name="q" value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" placeholder="ค้นหาหนังสือ..." class="w-full rounded-full border-0 py-2.5 pl-12 pr-4 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-emerald-300 sm:text-sm sm:leading-6">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </form>
                <div id="suggestion-box" class="absolute left-0 right-0 top-full mt-2 w-full z-50 hidden"></div>
            </div>
        </div>

        <div class="col-span-1 md:col-span-3 flex items-center justify-end gap-x-4">

            <div class="relative group py-2">
                <button class="flex items-center gap-1 hover:text-emerald-200 transition focus:outline-none">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <div class="absolute right-0 top-full pt-2 w-64 invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-200 z-50 transform origin-top-right">
                    <div class="bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden">
                        <div class="px-4 py-2 text-xs font-bold uppercase text-gray-400 border-b border-gray-100 bg-gray-50">หมวดหมู่หนังสือ</div>
                        <div class="py-1 max-h-64 overflow-y-auto scrollbar-hide">
                            <?php
                            if (isset($conn)) {
                                $cat_sql = "SELECT * FROM catagory ORDER BY Catagory_ID ASC";
                                $cat_query = mysqli_query($conn, $cat_sql);
                                if (mysqli_num_rows($cat_query) > 0) {
                                    while ($cat = mysqli_fetch_assoc($cat_query)) {
                                        echo '<a href="books_by_catagory.php?id=' . $cat['Catagory_ID'] . '" class="block px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-[#557251] transition">' . $cat['Catagory_Name'] . '</a>';
                                    }
                                }
                            }
                            ?>
                        </div>
                        <div class="border-t border-gray-100 bg-gray-50">
                            <a href="books_by_catagory.php?id=all" class="block px-4 py-3 text-sm font-bold text-[#557251] hover:bg-emerald-100 transition text-center hover:underline decoration-[#557251]">ดูหนังสือทั้งหมด &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (isset($_SESSION['customer_id'])): ?>
                <div class="relative group">
                    <a href="cart.php" id="cart-icon" class="flex items-center gap-1 hover:text-emerald-200 transition relative py-2">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                        <span id="cart-count" class="absolute top-0 -right-2 bg-red-500 text-white text-[10px] font-bold h-5 w-5 rounded-full flex items-center justify-center border-2 border-[#557251] <?php echo ($cart_qty == 0) ? 'hidden' : ''; ?>">
                            <?php echo $cart_qty; ?>
                        </span>
                    </a>
                    <div class="absolute right-0 top-full mt-2 w-80 bg-white text-gray-800 rounded-2xl shadow-2xl border border-gray-100 overflow-hidden invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-200 z-50 transform origin-top-right">
                        <div class="p-4 border-b border-gray-100 bg-gray-50 text-sm font-bold text-gray-800">รายการสินค้าของฉัน</div>
                        <div id="cart-dropdown-list" class="max-h-64 overflow-y-auto scrollbar-hide p-2 space-y-2">
                            <?php
                            if ($cart_qty > 0) {
                                $cid = $_SESSION['customer_id'];
                                $sql_cart = "SELECT b.Book_ID, b.Book_Name, b.Cover, cd.Quantity,
                                             (SELECT Price FROM history_price WHERE Book_ID = b.Book_ID ORDER BY Status_date DESC LIMIT 1) as Price 
                                             FROM cart_detail cd
                                             JOIN cart c ON cd.Cart_ID = c.Cart_ID
                                             JOIN book b ON cd.Book_ID = b.Book_ID
                                             WHERE c.Customer_ID = '$cid'";
                                $res_cart = mysqli_query($conn, $sql_cart);
                                if ($res_cart && mysqli_num_rows($res_cart) > 0) {
                                    while ($row = mysqli_fetch_assoc($res_cart)) {
                                        $qty = $row['Quantity'];
                                        $price = $row['Price'] ? $row['Price'] : 0;
                            ?>
                                        <div class="flex items-start gap-3 p-2 hover:bg-gray-50 rounded-lg transition">
                                            <div class="w-12 h-16 flex-shrink-0 bg-gray-200 rounded overflow-hidden">
                                                <img src="uploads/<?php echo $row['Cover']; ?>" class="w-full h-full object-cover">
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-gray-900 truncate"><?php echo $row['Book_Name']; ?></p>
                                                <p class="text-[10px] text-gray-500">รหัส: <?php echo str_pad($row['Book_ID'], 4, '0', STR_PAD_LEFT); ?></p>
                                                <p class="text-xs mt-1 text-gray-500">จำนวน: <span class="font-bold text-[#557251]"><?php echo $qty; ?></span></p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-xs font-bold text-gray-900">฿<?php echo number_format($price * $qty); ?></p>
                                                <button onclick="confirmDelete(event, 'cart_delete.php?id=<?php echo $row['Book_ID']; ?>')" class="text-[10px] text-red-400 hover:text-red-600 block mt-2 ml-auto">ลบ</button>
                                            </div>
                                        </div>
                            <?php
                                    }
                                }
                            } else {
                                echo '<p class="text-center text-xs text-gray-400 py-6">ไม่มีสินค้าในตะกร้า</p>';
                            }
                            ?>
                        </div>
                        <div class="p-3 bg-gray-50 border-t border-gray-100 text-center">
                            <a href="cart.php" class="block w-full rounded-full bg-[#557251] px-3 py-2 text-sm font-semibold text-white hover:bg-[#445b41] transition shadow-md">ดูตะกร้าสินค้า</a>
                        </div>
                    </div>
                </div>

                <div class="relative group ml-2">
                    <button class="flex items-center gap-2 hover:opacity-90 transition focus:outline-none py-2">
                        <div class="h-9 w-9 rounded-full bg-emerald-100 flex items-center justify-center text-[#557251] border-2 border-white shadow-sm flex-shrink-0">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                    </button>
                    <div class="absolute right-0 top-full mt-2 w-64 bg-white text-gray-800 rounded-2xl shadow-2xl border border-gray-100 overflow-hidden invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-200 z-50 transform origin-top-right">
                        <div class="p-6 text-center border-b border-gray-100">
                            <p class="text-gray-900 font-bold truncate"><?php echo $_SESSION['customer_name']; ?></p>
                            <p class="text-xs text-gray-500 truncate px-4"><?php echo isset($_SESSION['customer_email']) ? $_SESSION['customer_email'] : ''; ?></p>
                        </div>
                        <div class="p-2 bg-white">
                            <a href="edit_profile.php" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-[#557251] rounded-lg transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                                แก้ไขข้อมูลส่วนตัว
                            </a>
                            <a href="order_history.php" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-[#557251] rounded-lg transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                ประวัติการสั่งซื้อ
                            </a>
                        </div>
                        <div class="p-2 border-t border-gray-100 bg-gray-50">
                            <a href="logout.php" class="flex w-full items-center justify-center rounded-lg bg-[#557251] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#445b41] transition">ออกจากระบบ</a>
                        </div>
                    </div>
                </div>

            <?php else: ?>
                <a href="login.php" class="sm:hidden flex items-center justify-center text-white hover:text-emerald-200 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </a>

                <div class="hidden sm:flex items-center gap-x-3 border-l border-white/30 pl-6 flex-shrink-0">
                    <a href="login.php" class="text-sm font-medium text-white hover:text-emerald-200 transition whitespace-nowrap">เข้าสู่ระบบ</a>
                    <span class="text-white/50">|</span>
                    <a href="register.php" class="text-sm font-medium text-white hover:text-emerald-200 transition whitespace-nowrap">สมัครสมาชิก</a>
                </div>

            <?php endif; ?>
        </div>
    </nav>
</header>

<script>
    function showLoginAlert() {
        Swal.fire({
            title: 'คุณยังไม่ได้เข้าสู่ระบบ',
            text: "กรุณาเข้าสู่ระบบเพื่อสั่งซื้อสินค้า",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#557251',
            cancelButtonColor: '#d33',
            confirmButtonText: 'เข้าสู่ระบบ',
            cancelButtonText: 'สมัครสมาชิก'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'login.php';
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                window.location.href = 'register.php';
            }
        });
    }

    function confirmDelete(event, url) {
        event.preventDefault();
        Swal.fire({
            title: 'คุณแน่ใจไหม?',
            text: "ต้องการลบสินค้านี้ออกจากตะกร้า?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'ลบเลย!',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }

    function addToCart(bookId, btnElement) {
        const card = btnElement.closest('.group') || btnElement.closest('.bg-white');
        const img = card ? card.querySelector('img') : null;
        const cartIcon = document.getElementById('cart-icon');

        let flyImg = null;
        if (img && cartIcon) {
            flyImg = img.cloneNode();
            flyImg.classList.add('fly-img');
            const imgRect = img.getBoundingClientRect();
            flyImg.style.top = imgRect.top + 'px';
            flyImg.style.left = imgRect.left + 'px';
            flyImg.style.width = imgRect.width + 'px';
            flyImg.style.height = imgRect.height + 'px';
            document.body.appendChild(flyImg);
            const cartRect = cartIcon.getBoundingClientRect();
            setTimeout(() => {
                flyImg.style.top = (cartRect.top + 10) + 'px';
                flyImg.style.left = (cartRect.left + 10) + 'px';
                flyImg.style.width = '20px';
                flyImg.style.height = '20px';
                flyImg.style.opacity = '0.5';
            }, 10);
        }

        const formData = new FormData();
        formData.append('action', 'ajax_add');
        formData.append('book_id', bookId);
        formData.append('quantity', 1);

        fetch('cart_add.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (flyImg) setTimeout(() => flyImg.remove(), 800);
                if (data.status === 'success') {
                    const countBadge = document.getElementById('cart-count');
                    if (countBadge) {
                        countBadge.innerText = data.cart_count;
                        countBadge.classList.remove('hidden');
                    }
                    const dropdownList = document.getElementById('cart-dropdown-list');
                    if (dropdownList && data.cart_html) {
                        dropdownList.innerHTML = data.cart_html;
                    }
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: true
                    });
                    Toast.fire({
                        icon: 'success',
                        title: 'เพิ่มลงตะกร้าแล้ว'
                    });
                } else if (data.status === 'not_login') {
                    showLoginAlert();
                } else if (data.status === 'error') {
                    Swal.fire({
                        icon: 'error',
                        title: 'ผิดพลาด',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                if (flyImg) flyImg.remove();
                console.error('Error:', error);
            });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search-input');
        const suggestionBox = document.getElementById('suggestion-box');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const keyword = this.value.trim();
                if (keyword.length > 0) {
                    const formData = new FormData();
                    formData.append('keyword', keyword);
                    fetch('search_ajax.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.text())
                        .then(data => {
                            if (data.trim() !== "") {
                                suggestionBox.innerHTML = data;
                                suggestionBox.classList.remove('hidden');
                            } else {
                                suggestionBox.classList.add('hidden');
                            }
                        });
                } else {
                    suggestionBox.classList.add('hidden');
                }
            });
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !suggestionBox.contains(e.target)) {
                    suggestionBox.classList.add('hidden');
                }
            });
        }
    });
</script>