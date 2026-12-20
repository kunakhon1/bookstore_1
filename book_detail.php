<?php
// book_detail.php
require_once 'header.php'; // เรียกใช้ Header และ Connect DB ในตัว

// 1. รับค่า Book ID จาก URL
if (isset($_GET['id'])) {
    $book_id = mysqli_real_escape_string($conn, $_GET['id']);

    // 2. ดึงข้อมูลหนังสือ + ชื่อหมวดหมู่
    $sql = "SELECT b.*, c.Catagory_Name 
            FROM book b 
            LEFT JOIN catagory c ON b.Catagory_ID = c.Catagory_ID 
            WHERE b.Book_ID = '$book_id'";
    $result = mysqli_query($conn, $sql);
    $book = mysqli_fetch_assoc($result);

    // ถ้าไม่เจอหนังสือ ให้เด้งกลับหน้าแรก
    if (!$book) {
        echo "<script>alert('ไม่พบข้อมูลหนังสือ'); window.location='index.php';</script>";
        exit();
    }

    // 3. ดึงราคาล่าสุด
    $price_sql = "SELECT Price FROM history_price WHERE Book_ID = '$book_id' ORDER BY Status_date DESC LIMIT 1";
    $price_res = mysqli_query($conn, $price_sql);
    $price_row = mysqli_fetch_assoc($price_res);
    $price = ($price_row) ? $price_row['Price'] : 0;
} else {
    header("location: index.php");
    exit();
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $book['Book_Name']; ?> - BookStation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }

        /* ซ่อนลูกศรใน input number */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <main class="flex-grow">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

            <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="index.php" class="hover:text-[#557251]">หน้าหลัก</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4" />
                            </svg>
                            <a href="books_by_catagory.php?id=<?php echo $book['Catagory_ID']; ?>" class="hover:text-[#557251] ml-1 md:ml-2">
                                <?php echo $book['Catagory_Name']; ?>
                            </a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4" />
                            </svg>
                            <span class="ml-1 md:ml-2 text-gray-400 truncate max-w-[200px]"><?php echo $book['Book_Name']; ?></span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-0">

                    <div class="bg-gray-100 p-8 flex items-center justify-center relative group">
                        <div class="relative w-[300px] aspect-[3/4] shadow-2xl rounded-lg overflow-hidden transform transition duration-500 group-hover:scale-105">
                            <img src="uploads/<?php echo $book['Cover']; ?>"
                                alt="<?php echo $book['Book_Name']; ?>"
                                class="w-full h-full object-contain bg-white">
                        </div>
                    </div>

                    <div class="p-8 md:p-12 flex flex-col h-full">
                        <h1 class="text-3xl font-bold text-gray-900 leading-tight mb-2">
                            <?php echo $book['Book_Name']; ?>
                        </h1>

                        <div class="text-sm text-gray-500 space-y-1 mb-6 border-b border-gray-100 pb-6">
                            <p>รหัสสินค้า : <span class="text-gray-900 font-medium">BK-<?php echo str_pad($book['Book_ID'], 4, '0', STR_PAD_LEFT); ?></span></p>
                            <p>ผู้แต่ง : <span class="text-gray-900 font-medium"><?php echo $book['Author']; ?></span></p>
                            <p>สำนักพิมพ์ : <span class="text-gray-900 font-medium"><?php echo $book['Publisher']; ?></span></p>
                            <p>หมวดหมู่ : <span class="text-[#557251] font-medium bg-emerald-50 px-2 py-0.5 rounded text-xs"><?php echo $book['Catagory_Name']; ?></span></p>
                        </div>

                        <div class="mb-8">
                            <p class="text-4xl font-bold text-[#557251]">
                                ฿ <?php echo number_format($price, 2); ?>
                            </p>
                            <p class="text-sm mt-2 text-gray-500">
                                สถานะสินค้า :
                                <?php if ($book['Stock_Remain'] > 0): ?>
                                    <span class="text-green-600 font-medium">มีสินค้า (<?php echo $book['Stock_Remain']; ?> ชิ้น)</span>
                                <?php else: ?>
                                    <span class="text-red-500 font-medium">สินค้าหมด</span>
                                <?php endif; ?>
                            </p>
                        </div>

                        <form action="cart_add.php" method="POST" class="mt-auto">
                            <input type="hidden" name="book_id" value="<?php echo $book['Book_ID']; ?>">

                            <?php if ($book['Stock_Remain'] > 0): ?>
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                                        <button type="button" id="btn-minus" onclick="decrementValue()"
                                            class="w-10 h-10 flex items-center justify-center bg-gray-50 hover:bg-gray-100 text-gray-600 transition disabled:opacity-50 disabled:cursor-not-allowed">
                                            -
                                        </button>

                                        <input type="number" id="qty" name="quantity" value="1" min="1" max="<?php echo $book['Stock_Remain']; ?>"
                                            class="w-14 h-10 text-center border-x border-gray-300 focus:outline-none text-gray-700 font-medium"
                                            oninput="validateInput(this)" onblur="checkEmpty(this)">

                                        <button type="button" id="btn-plus" onclick="incrementValue()"
                                            class="w-10 h-10 flex items-center justify-center bg-gray-50 hover:bg-gray-100 text-gray-600 transition disabled:opacity-50 disabled:cursor-not-allowed">
                                            +
                                        </button>
                                    </div>

                                    <?php if (isset($_SESSION['customer_id'])): ?>
                                        <button type="submit" name="add_to_cart" class="flex-1 bg-[#557251] text-white h-10 rounded-lg font-bold shadow-md hover:bg-[#445b41] hover:shadow-lg transition flex items-center justify-center gap-2 active:scale-95">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                            เพิ่มลงตะกร้า
                                        </button>
                                    <?php else: ?>
                                        <button type="button" onclick="showLoginAlert()" class="flex-1 bg-[#557251] text-white h-10 rounded-lg font-bold shadow-md hover:bg-[#445b41] hover:shadow-lg transition flex items-center justify-center gap-2 active:scale-95">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                            เพิ่มลงตะกร้า
                                        </button>
                                    <?php endif; ?>

                                </div>
                            <?php else: ?>
                                <button type="button" disabled class="w-full bg-gray-300 text-gray-500 h-10 rounded-lg font-bold cursor-not-allowed">
                                    สินค้าหมดชั่วคราว
                                </button>
                            <?php endif; ?>
                        </form>

                        <div class="mt-8">
                            <h3 class="font-bold text-gray-900 mb-2">คำอธิบายรายละเอียดสินค้า :</h3>
                            <p class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">
                                <?php
                                // ✅ ลบคำว่า [DRAFT] ออกก่อนแสดงผล (ถ้ามี)
                                echo str_replace("[DRAFT]", "", $book['Detail']);
                                ?>
                            </p>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </main>

    <?php require_once 'footer.php'; ?>

    <script>
        function updateButtonState() {
            var input = document.getElementById('qty');
            var btnMinus = document.getElementById('btn-minus');
            var btnPlus = document.getElementById('btn-plus');

            var value = parseInt(input.value);
            var max = parseInt(input.getAttribute('max'));

            if (isNaN(value)) value = 1;

            if (value <= 1) {
                btnMinus.disabled = true;
            } else {
                btnMinus.disabled = false;
            }

            if (value >= max) {
                btnPlus.disabled = true;
            } else {
                btnPlus.disabled = false;
            }
        }

        function validateInput(input) {
            var value = input.value;
            var max = parseInt(input.getAttribute('max'));

            if (value === "") return;

            var numVal = parseInt(value);

            if (isNaN(numVal) || numVal < 1) {
                input.value = 1;
            } else if (numVal > max) {
                input.value = max;
            }
            updateButtonState();
        }

        function checkEmpty(input) {
            if (input.value === "" || isNaN(parseInt(input.value))) {
                input.value = 1;
                updateButtonState();
            }
        }

        function incrementValue() {
            var input = document.getElementById('qty');
            var value = parseInt(input.value);
            var max = parseInt(input.getAttribute('max'));

            if (isNaN(value)) value = 1;

            if (value < max) {
                input.value = value + 1;
            }
            updateButtonState();
        }

        function decrementValue() {
            var input = document.getElementById('qty');
            var value = parseInt(input.value);

            if (isNaN(value)) value = 1;

            if (value > 1) {
                input.value = value - 1;
            }
            updateButtonState();
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateButtonState();
        });
    </script>

</body>

</html>