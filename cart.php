<?php
require_once 'header.php';

if (!isset($_SESSION['customer_id'])) {
    echo "<script>window.location='login.php';</script>";
    exit();
}

$customer_id = $_SESSION['customer_id'];
$cart_items = [];

// แก้ Query ให้ตรงกับชื่อฟิลด์จริง (Quantity)
$sql = "SELECT cd.Quantity, cd.Book_ID, b.Book_Name, b.Cover, b.Stock_Remain,
        (SELECT Price FROM history_price WHERE Book_ID = b.Book_ID ORDER BY History_Price_ID DESC LIMIT 1) as Current_Price
        FROM cart_detail cd
        JOIN cart c ON cd.Cart_ID = c.Cart_ID
        JOIN book b ON cd.Book_ID = b.Book_ID
        WHERE c.Customer_ID = '$customer_id'";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    // ใช้ Quantity
    $real_qty = $row['Quantity'];
    if ($real_qty > $row['Stock_Remain']) {
        $real_qty = $row['Stock_Remain'];
    }

    // แปลงชื่อตัวแปรให้ HTML ด้านล่างใช้งานได้เหมือนเดิม
    $row['qty'] = $real_qty;
    $row['Price'] = $row['Current_Price'];
    $row['total'] = $real_qty * $row['Current_Price']; // คำนวณสด เพราะใน DB ไม่มีเก็บ

    $cart_items[] = $row;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ตะกร้าสินค้า - BookStation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }

        /* ซ่อนลูกศร input number */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <main class="flex-grow mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 w-full">
        <h1 class="text-2xl font-bold mb-6 text-gray-800 flex items-center gap-2">
            ตะกร้าสินค้า
            <span class="text-base font-normal text-gray-500">(<?php echo count($cart_items); ?> รายการ)</span>
        </h1>

        <div class="flex flex-col lg:flex-row gap-8">

            <div class="flex-1">

                <?php if (count($cart_items) > 0): ?>
                    <div class="flex justify-between items-center mb-4 px-2">
                        <label class="flex items-center gap-2 cursor-pointer text-gray-600 hover:text-gray-800 transition select-none">
                            <input type="checkbox" id="select-all" class="h-5 w-5 rounded border-gray-300 text-[#557251] focus:ring-[#557251]" onchange="toggleSelectAll(this)" checked>
                            <span class="text-sm font-medium">เลือกทั้งหมด</span>
                        </label>
                        <button onclick="deleteSelected()" class="text-sm text-red-500 hover:text-red-700 font-medium flex items-center gap-1 transition px-3 py-1 rounded hover:bg-red-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            ลบรายการที่เลือก
                        </button>
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <?php if (count($cart_items) > 0): ?>
                        <div class="divide-y divide-gray-100">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="p-6 flex gap-6 items-center hover:bg-gray-50 transition item-row" id="row-<?php echo $item['Book_ID']; ?>">

                                    <div class="flex h-5 items-center">
                                        <input type="checkbox"
                                            class="select-item h-5 w-5 rounded border-gray-300 text-[#557251] focus:ring-[#557251] cursor-pointer"
                                            data-id="<?php echo $item['Book_ID']; ?>"
                                            data-price="<?php echo $item['Price']; ?>"
                                            checked
                                            onchange="calculateTotal()">
                                    </div>

                                    <div class="h-24 w-16 flex-shrink-0 overflow-hidden rounded-md border border-gray-200 bg-gray-100">
                                        <img src="uploads/<?php echo $item['Cover']; ?>" alt="" class="h-full w-full object-cover object-center">
                                    </div>

                                    <div class="flex flex-1 flex-col">
                                        <div>
                                            <div class="flex justify-between text-base font-medium text-gray-900">
                                                <h3><a href="book_detail.php?id=<?php echo $item['Book_ID']; ?>"><?php echo $item['Book_Name']; ?></a></h3>
                                                <p class="ml-4">฿<?php echo number_format($item['total']); ?></p>
                                            </div>
                                            <p class="mt-1 text-xs text-gray-500">
                                                สินค้าคงเหลือ: <span class="text-[#557251] font-bold"><?php echo $item['Stock_Remain']; ?></span> เล่ม
                                            </p>
                                        </div>
                                        <div class="flex flex-1 items-end justify-between text-sm">

                                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden mt-2 h-8">
                                                <button type="button"
                                                    id="btn-minus-<?php echo $item['Book_ID']; ?>"
                                                    onclick="changeQty(<?php echo $item['Book_ID']; ?>, -1, <?php echo $item['Stock_Remain']; ?>)"
                                                    class="w-8 h-full flex items-center justify-center bg-gray-50 hover:bg-gray-200 text-gray-600 transition disabled:opacity-50">
                                                    -
                                                </button>

                                                <input type="number"
                                                    id="qty-<?php echo $item['Book_ID']; ?>"
                                                    value="<?php echo $item['qty']; ?>"
                                                    max="<?php echo $item['Stock_Remain']; ?>"
                                                    oninput="validateCartInput(this, <?php echo $item['Stock_Remain']; ?>)"
                                                    onchange="manualUpdate(this, <?php echo $item['Book_ID']; ?>, <?php echo $item['Stock_Remain']; ?>)"
                                                    class="w-12 h-full text-center border-x border-gray-300 focus:outline-none text-gray-900 font-medium text-sm">

                                                <button type="button"
                                                    id="btn-plus-<?php echo $item['Book_ID']; ?>"
                                                    onclick="changeQty(<?php echo $item['Book_ID']; ?>, 1, <?php echo $item['Stock_Remain']; ?>)"
                                                    class="w-8 h-full flex items-center justify-center bg-gray-50 hover:bg-gray-200 text-gray-600 transition disabled:opacity-50">
                                                    +
                                                </button>
                                            </div>

                                            <div class="flex">
                                                <a href="cart_delete.php?id=<?php echo $item['Book_ID']; ?>"
                                                    onclick="confirmDelete(event, this.href)"
                                                    class="font-medium text-gray-400 hover:text-red-500 transition cursor-pointer p-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="p-10 text-center text-gray-500">
                            <p class="text-lg">ไม่มีสินค้าในตะกร้า</p>
                            <a href="index.php" class="text-[#557251] underline mt-2 inline-block">ไปเลือกซื้อหนังสือกันเลย</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="w-full lg:w-80">
                <div class="bg-gray-100 rounded-xl p-6 sticky top-24">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 text-center">รายการสั่งซื้อ</h2>
                    <div class="flex justify-between mb-2 text-sm text-gray-600">
                        <p>จำนวนที่เลือก</p>
                        <p><span id="summary-qty">0</span> เล่ม</p>
                    </div>
                    <div class="border-t border-gray-300 my-4"></div>
                    <div class="flex justify-between mb-6">
                        <p class="text-base font-bold text-gray-900">ราคารวม</p>
                        <p class="text-xl font-bold text-gray-900">฿<span id="summary-total">0</span></p>
                    </div>
                    <button id="btn-checkout"
                        onclick="processCheckout()"
                        class="block w-full rounded-full bg-[#557251] px-6 py-3 text-base font-medium text-white shadow-sm hover:bg-[#445b41] text-center transition disabled:opacity-50 disabled:cursor-not-allowed">
                        ชำระสินค้า
                    </button>
                </div>
            </div>

        </div>
    </main>

    <?php require_once 'footer.php'; ?>

    <script>
        // ✅ 1. ฟังก์ชันเลือกทั้งหมด
        function toggleSelectAll(source) {
            const checkboxes = document.querySelectorAll('.select-item');
            checkboxes.forEach(cb => {
                cb.checked = source.checked;
            });
            calculateTotal();
        }

        // ✅ 2. ฟังก์ชันลบหลายรายการ (Bulk Delete)
        function deleteSelected() {
            const selected = document.querySelectorAll('.select-item:checked');

            if (selected.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'แจ้งเตือน',
                    text: 'กรุณาเลือกสินค้าอย่างน้อย 1 รายการเพื่อลบ',
                    confirmButtonColor: '#557251'
                });
                return;
            }

            // เก็บ ID ของรายการที่จะลบ
            const ids = Array.from(selected).map(cb => cb.getAttribute('data-id'));

            Swal.fire({
                title: 'ยืนยันการลบหมู่?',
                text: `คุณต้องการลบสินค้าที่เลือกจำนวน ${ids.length} รายการออกจากตะกร้า?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'ลบเลย!',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    // ส่ง AJAX ไปลบที่ server
                    const formData = new FormData();
                    ids.forEach(id => formData.append('ids[]', id)); // ส่งเป็น array

                    fetch('cart_delete_multi.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'ลบเรียบร้อย',
                                    showConfirmButton: false,
                                    timer: 1000
                                }).then(() => {
                                    window.location.reload();
                                });
                            }
                        })
                        .catch(error => console.error('Error:', error));
                }
            });
        }

        // 3. ฟังก์ชันคำนวณยอดเงินรวม
        function calculateTotal() {
            let totalQty = 0;
            let totalPrice = 0;
            const checkboxes = document.querySelectorAll('.select-item');
            const selectAllBox = document.getElementById('select-all');
            const checkoutBtn = document.getElementById('btn-checkout');

            let allChecked = true;

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    const id = cb.getAttribute('data-id');
                    const price = parseFloat(cb.getAttribute('data-price'));
                    const inputQty = document.getElementById('qty-' + id);
                    const qty = parseInt(inputQty.value) || 0;

                    totalQty += qty;
                    totalPrice += price * qty;
                } else {
                    allChecked = false;
                }
            });

            // อัปเดตสถานะปุ่มเลือกทั้งหมด
            if (selectAllBox) selectAllBox.checked = (checkboxes.length > 0 && allChecked);

            document.getElementById('summary-qty').innerText = totalQty;
            document.getElementById('summary-total').innerText = totalPrice.toLocaleString();
            checkoutBtn.disabled = (totalQty === 0);
        }

        // 4. ฟังก์ชันตรวจสอบค่าขณะพิมพ์
        function validateCartInput(input, maxStock) {
            let val = parseInt(input.value);
            if (input.value === "") return;
            if (isNaN(val) || val < 1) {} else if (val > maxStock) {
                input.value = maxStock;
            }
            updateRowButtons(input.id.replace('qty-', ''), input.value, maxStock);
        }

        function updateRowButtons(bookId, currentVal, maxStock) {
            const btnMinus = document.getElementById('btn-minus-' + bookId);
            const btnPlus = document.getElementById('btn-plus-' + bookId);
            const val = parseInt(currentVal) || 0;
            btnMinus.disabled = (val <= 1);
            btnPlus.disabled = (val >= maxStock);
        }

        function changeQty(bookId, delta, maxStock) {
            const input = document.getElementById('qty-' + bookId);
            let currentVal = parseInt(input.value) || 0;
            let newVal = currentVal + delta;
            if (newVal < 1) newVal = 1;
            if (newVal > maxStock) newVal = maxStock;
            input.value = newVal;
            updateRowButtons(bookId, newVal, maxStock);
            updateServerCart(bookId, newVal);
        }

        function manualUpdate(input, bookId, maxStock) {
            let val = parseInt(input.value);
            if (isNaN(val) || val < 1) {
                val = 1;
            } else if (val > maxStock) {
                val = maxStock;
            }
            input.value = val;
            updateRowButtons(bookId, val, maxStock);
            updateServerCart(bookId, val);
        }

        function updateServerCart(bookId, qty) {
            const formData = new FormData();
            formData.append('id', bookId);
            formData.append('action', 'set_qty');
            formData.append('qty', qty);
            fetch('cart_update.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        calculateTotal();
                    }
                });
        }

        function confirmDelete(event, url) {
            event.preventDefault();
            Swal.fire({
                title: 'ยืนยันการลบ?',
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

        document.addEventListener('DOMContentLoaded', () => {
            calculateTotal();
            // เช็คปุ่ม Disable ตอนโหลด
            const inputs = document.querySelectorAll('input[type="number"]');
            inputs.forEach(input => {
                const bookId = input.id.replace('qty-', '');
                const max = parseInt(input.getAttribute('max'));
                updateRowButtons(bookId, input.value, max);
            });
        });

        // ... (ฟังก์ชันเดิม calculateTotal, updateQty ฯลฯ เก็บไว้เหมือนเดิม) ...

        // ✅ ฟังก์ชันกดชำระเงิน
        function processCheckout() {
            const checkboxes = document.querySelectorAll('.select-item:checked');

            if (checkboxes.length === 0) {
                Swal.fire('แจ้งเตือน', 'กรุณาเลือกสินค้าที่ต้องการชำระเงิน', 'warning');
                return;
            }

            // เก็บ ID หนังสือที่เลือก
            const selectedIds = Array.from(checkboxes).map(cb => cb.getAttribute('data-id'));
            const totalAmount = document.getElementById('summary-total').innerText;

            Swal.fire({
                title: 'ยืนยันการสั่งซื้อ?',
                text: `ยอดรวมทั้งสิ้น ${totalAmount} บาท`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#557251',
                cancelButtonColor: '#d33',
                confirmButtonText: 'ยืนยัน, ชำระเงิน',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {

                    // แสดง Loading
                    Swal.fire({
                        title: 'กำลังประมวลผล...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });

                    const formData = new FormData();
                    selectedIds.forEach(id => formData.append('selected_books[]', id));

                    fetch('checkout_db.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'สั่งซื้อสำเร็จ!',
                                    text: 'ระบบกำลังพาท่านไปหน้าประวัติการสั่งซื้อ',
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    // ✅ เด้งไปหน้าประวัติการสั่งซื้อ
                                    window.location.href = 'order_history.php';
                                });
                            } else {
                                Swal.fire('เกิดข้อผิดพลาด', data.message, 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire('เกิดข้อผิดพลาด', 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้', 'error');
                        });
                }
            });
        }
    </script>

</body>

</html>