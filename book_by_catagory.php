<?php
require_once 'header.php';

// --- 1. การตั้งค่าเบื้องต้น ---
$limit = 16;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$start = ($page - 1) * $limit;

// รับค่า ID หมวดหมู่
if (isset($_GET['id'])) {
  $cat_id = mysqli_real_escape_string($conn, $_GET['id']);

  if ($cat_id == 'all') {
    $page_title = "หนังสือทั้งหมด";
    // ✅ กรองสินค้า Draft ออก
    $where_sql = "WHERE b.Detail NOT LIKE '%[DRAFT]%'";
  } else {
    $sql_cat = "SELECT Catagory_Name FROM catagory WHERE Catagory_ID = '$cat_id'";
    $res_cat = mysqli_query($conn, $sql_cat);
    $row_cat = mysqli_fetch_assoc($res_cat);

    $page_title = $row_cat ? $row_cat['Catagory_Name'] : "ไม่พบหมวดหมู่";
    // ✅ กรองสินค้า Draft ออก (ต้องใช้ AND)
    $where_sql = "WHERE b.Catagory_ID = '$cat_id' AND b.Detail NOT LIKE '%[DRAFT]%'";
  }
} else {
  header("location: index.php");
  exit();
}

// --- 2. สร้าง SQL Sort ---
switch ($sort) {
  case 'price_high':
    $order_sql = "ORDER BY Current_Price DESC";
    break;
  case 'price_low':
    $order_sql = "ORDER BY Current_Price ASC";
    break;
  default:
    $order_sql = "ORDER BY b.Book_ID DESC";
    break;
}

// --- 3. Pagination ---
$sql_count = "SELECT COUNT(*) as total FROM book b $where_sql";
$res_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($res_count);
$total_items = $row_count['total'];
$total_pages = ceil($total_items / $limit);

// --- 4. ดึงข้อมูลหนังสือ ---
$sql_books = "SELECT b.*, 
              (SELECT hp.Price FROM history_price hp WHERE hp.Book_ID = b.Book_ID ORDER BY hp.Status_date DESC LIMIT 1) as Current_Price 
              FROM book b 
              $where_sql 
              $order_sql 
              LIMIT $start, $limit";

$res_books = mysqli_query($conn, $sql_books);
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

  <?php require_once 'header.php'; ?>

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
            $sql_all_cats = "SELECT * FROM catagory ORDER BY Catagory_ID ASC";
            $res_all_cats = mysqli_query($conn, $sql_all_cats);
            while ($cat_item = mysqli_fetch_array($res_all_cats)) {
              $isActive = ($cat_id != 'all' && $cat_item['Catagory_ID'] == $cat_id);
              $active_class = $isActive ? "bg-emerald-50 text-[#557251] font-bold" : "text-gray-600 hover:bg-gray-50 hover:text-[#557251] font-medium";
            ?>
              <a href="books_by_catagory.php?id=<?php echo $cat_item['Catagory_ID']; ?>" class="flex items-center px-4 py-3 text-sm rounded-xl transition <?php echo $active_class; ?>">
                <?php echo $cat_item['Catagory_Name']; ?>
              </a>
            <?php } ?>
            <a href="books_by_catagory.php?id=all" class="flex items-center px-4 py-3 text-sm rounded-xl transition <?php echo ($cat_id == 'all') ? "bg-emerald-50 text-[#557251] font-bold" : "text-gray-600 hover:bg-gray-50 hover:text-[#557251] font-medium"; ?>">
              ดูสินค้าทั้งหมด
            </a>
          </nav>
        </div>
      </aside>

      <section class="flex-1">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
          <div class="flex items-center gap-4">
            <a href="index.php" class="p-2 hover:bg-gray-200 rounded-full transition text-gray-500">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
            </a>
            <div>
              <h1 class="text-3xl font-black text-gray-900 tracking-tight"><?php echo $page_title; ?></h1>
              <p class="text-sm text-gray-500 mt-1">พบหนังสือ <?php echo $total_items; ?> เล่ม (หน้า <?php echo $page; ?>/<?php echo ($total_pages > 0 ? $total_pages : 1); ?>)</p>
            </div>
          </div>

          <form id="filterForm" method="GET" action="books_by_catagory.php">
            <input type="hidden" name="id" value="<?php echo $cat_id; ?>">
            <div class="relative">
              <select name="sort" onchange="document.getElementById('filterForm').submit()"
                class="appearance-none w-full sm:w-48 bg-white border border-gray-200 text-gray-700 py-2.5 px-4 pr-8 rounded-full leading-tight focus:outline-none focus:bg-white focus:border-[#557251] text-sm font-medium cursor-pointer shadow-sm">
                <option value="newest" <?php if ($sort == 'newest') echo 'selected'; ?>>✨ มาใหม่ล่าสุด</option>
                <option value="price_high" <?php if ($sort == 'price_high') echo 'selected'; ?>>💰 ราคา แพง-ถูก</option>
                <option value="price_low" <?php if ($sort == 'price_low') echo 'selected'; ?>>🏷️ ราคา ถูก-แพง</option>
              </select>
              <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                  <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                </svg>
              </div>
            </div>
          </form>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
          <?php
          if (mysqli_num_rows($res_books) > 0) {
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

                      <?php if ($book['Stock_Remain'] > 0): ?>
                        <button onclick="addToCart(<?php echo $book['Book_ID']; ?>, this)"
                          class="p-2 text-white bg-[#557251] hover:bg-[#445b41] rounded-xl shadow-md transition active:scale-95 cursor-pointer">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                          </svg>
                        </button>
                      <?php else: ?>
                        <button disabled class="p-2 bg-gray-300 text-gray-500 rounded-xl shadow-none cursor-not-allowed">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                          </svg>
                        </button>
                      <?php endif; ?>

                    </div>
                  </div>
                </div>
              </div>
          <?php
            }
          } else {
            echo '<div class="col-span-full py-20 text-center text-gray-400 flex flex-col items-center">
                    <p class="text-lg">ยังไม่มีหนังสือในหมวดหมู่นี้</p>
                  </div>';
          }
          ?>
        </div>

        <?php if ($total_pages > 1): ?>
          <div class="mt-12 flex justify-center">
            <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
              <?php if ($page > 1): ?>
                <a href="?id=<?php echo $cat_id; ?>&sort=<?php echo $sort; ?>&page=<?php echo $page - 1; ?>" class="relative inline-flex items-center rounded-l-md px-3 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                  <span class="sr-only">Previous</span>
                  <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                  </svg>
                </a>
              <?php endif; ?>

              <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?id=<?php echo $cat_id; ?>&sort=<?php echo $sort; ?>&page=<?php echo $i; ?>"
                  class="relative inline-flex items-center px-4 py-2 text-sm font-semibold ring-1 ring-inset ring-gray-300 focus:z-20 focus:outline-offset-0 <?php echo ($i == $page) ? 'z-10 bg-[#557251] text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600' : 'text-gray-900 hover:bg-gray-50'; ?>">
                  <?php echo $i; ?>
                </a>
              <?php endfor; ?>

              <?php if ($page < $total_pages): ?>
                <a href="?id=<?php echo $cat_id; ?>&sort=<?php echo $sort; ?>&page=<?php echo $page + 1; ?>" class="relative inline-flex items-center rounded-r-md px-3 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                  <span class="sr-only">Next</span>
                  <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                  </svg>
                </a>
              <?php endif; ?>
            </nav>
          </div>
        <?php endif; ?>
      </section>
    </div>
  </main>
  <?php require_once 'footer.php'; ?>
</body>

</html>