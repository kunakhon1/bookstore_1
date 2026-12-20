<?php
require_once 'header.php';

// 1. รับค่าคำค้นหา
$q = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$page_title = "ผลการค้นหา: \"" . htmlspecialchars($q) . "\"";

// 2. สร้าง SQL ค้นหา (ค้นจากชื่อเรื่อง หรือ ชื่อผู้แต่ง)
if ($q != "") {
    $sql_books = "SELECT b.*, 
                  (SELECT hp.Price FROM history_price hp WHERE hp.Book_ID = b.Book_ID ORDER BY hp.Status_date DESC LIMIT 1) as Current_Price 
                  FROM book b 
                  WHERE b.Book_Name LIKE '%$q%' OR b.Author LIKE '%$q%'
                  ORDER BY b.Book_ID DESC";
} else {
    // ถ้าไม่ได้พิมพ์อะไรมา ให้แสดงทั้งหมด
    $sql_books = "SELECT b.*, 
                  (SELECT hp.Price FROM history_price hp WHERE hp.Book_ID = b.Book_ID ORDER BY hp.Status_date DESC LIMIT 1) as Current_Price 
                  FROM book b 
                  ORDER BY b.Book_ID DESC";
    $page_title = "หนังสือทั้งหมด";
}

$res_books = mysqli_query($conn, $sql_books);
$count = mysqli_num_rows($res_books);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $page_title; ?> - BookStation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 w-full flex-grow">
        <div class="flex flex-col lg:flex-row gap-8">

            <aside class="w-full lg:w-64 flex-shrink-0">
                <div class="sticky top-24 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-[#557251] p-4">
                        <h3 class="font-bold text-white flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            หมวดหมู่ทั้งหมด
                        </h3>
                    </div>
                    <nav class="p-2 space-y-1 max-h-[70vh] overflow-y-auto scrollbar-hide">
                        <?php
                        // ดึงหมวดหมู่มาแสดงซ้ำเพื่อให้กดเปลี่ยนได้เลย
                        $sql_all_cats = "SELECT * FROM catagory ORDER BY Catagory_ID ASC";
                        $res_all_cats = mysqli_query($conn, $sql_all_cats);
                        while ($cat_item = mysqli_fetch_array($res_all_cats)) {
                        ?>
                            <a href="books_by_catagory.php?id=<?php echo $cat_item['Catagory_ID']; ?>" class="flex items-center px-4 py-3 text-sm rounded-xl text-gray-600 hover:bg-gray-50 hover:text-[#557251] font-medium transition">
                                <?php echo $cat_item['Catagory_Name']; ?>
                            </a>
                        <?php } ?>
                        <a href="books_by_catagory.php?id=all" class="flex items-center px-4 py-3 text-sm rounded-xl text-gray-600 hover:bg-gray-50 hover:text-[#557251] font-medium transition">
                            ดูสินค้าทั้งหมด
                        </a>
                    </nav>
                </div>
            </aside>

            <section class="flex-1">
                <div class="mb-8 flex items-center gap-4">
                    <a href="index.php" class="p-2 hover:bg-gray-200 rounded-full transition text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-3xl font-black text-gray-900 tracking-tight">ผลการค้นหา</h1>
                        <p class="text-sm text-gray-500 mt-1">
                            คำค้นหา: <span class="text-[#557251] font-bold">"<?php echo htmlspecialchars($q); ?>"</span>
                            (พบ <?php echo $count; ?> รายการ)
                        </p>
                    </div>
                </div>

                <?php if ($count > 0): ?>
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
                        <?php
                        while ($book = mysqli_fetch_assoc($res_books)) {
                            $price = ($book['Current_Price']) ? $book['Current_Price'] : 0;
                        ?>

                            <div class="bg-white p-4 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex flex-col h-full">
                                <div class="aspect-[3/4] w-full bg-gray-100 rounded-2xl overflow-hidden mb-4 relative">
                                    <img src="uploads/<?php echo $book['Cover']; ?>" alt="<?php echo $book['Book_Name']; ?>" class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
                                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                                        <a href="book_detail.php?id=<?php echo $book['Book_ID']; ?>" class="bg-white text-gray-800 px-4 py-2 rounded-full text-xs font-bold shadow-lg transform translate-y-4 group-hover:translate-y-0 transition duration-300">ดูรายละเอียด</a>
                                    </div>
                                </div>

                                <div class="flex-1 flex flex-col">
                                    <p class="text-xs text-gray-400 mb-1"><?php echo $book['Author']; ?></p>
                                    <h2 class="text-sm font-bold text-gray-800 line-clamp-2 leading-relaxed mb-auto" title="<?php echo $book['Book_Name']; ?>">
                                        <?php echo $book['Book_Name']; ?>
                                    </h2>

                                    <div class="mt-auto pt-4">
                                        <p class="text-xs text-gray-500 mb-2">
                                            สินค้าคงเหลือ: <span class="font-bold text-[#557251]"><?php echo $book['Stock_Remain']; ?></span> เล่ม
                                        </p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-lg font-black text-[#557251]">฿ <?php echo number_format($price, 2); ?></span>
                                            <button class="p-2 text-white bg-[#557251] hover:bg-[#445b41] rounded-xl shadow-md transition active:scale-95">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col items-center justify-center py-20 bg-white rounded-3xl border border-dashed border-gray-300">
                        <svg class="h-20 w-20 text-gray-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">ไม่พบหนังสือที่คุณค้นหา</h3>
                        <p class="text-gray-500">ลองใช้คำค้นหาอื่น หรือดูหนังสือในหมวดหมู่ต่างๆ แทน</p>
                        <a href="index.php" class="mt-6 px-6 py-2.5 bg-[#557251] text-white rounded-full hover:bg-[#445b41] transition shadow-lg shadow-emerald-900/20 font-medium text-sm">
                            กลับไปหน้าแรก
                        </a>
                    </div>
                <?php endif; ?>

            </section>

        </div>
    </main>

    <?php require_once 'footer.php'; ?>

</body>

</html>