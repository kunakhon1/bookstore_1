<?php
require_once 'header.php';

// --- 1. การตั้งค่าเบื้องต้น ---
$limit = 16;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1; // ป้องกันเลขหน้าติดลบ
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$start = ($page - 1) * $limit;

// รับค่า ID หมวดหมู่
if (isset($_GET['id'])) {
  $cat_id = mysqli_real_escape_string($conn, $_GET['id']);

  if ($cat_id == 'all') {
    $page_title = "หนังสือทั้งหมด";
    // ✅ เพิ่มเงื่อนไข AND b.Detail NOT LIKE '%[DRAFT]%' เข้าไป
    $where_sql = "WHERE b.Detail NOT LIKE '%[DRAFT]%'";
  } else {
    $sql_cat = "SELECT Catagory_Name FROM catagory WHERE Catagory_ID = '$cat_id'";
    $res_cat = mysqli_query($conn, $sql_cat);
    $row_cat = mysqli_fetch_assoc($res_cat);

    $page_title = $row_cat ? $row_cat['Catagory_Name'] : "ไม่พบหมวดหมู่";
    // ✅ เพิ่มเงื่อนไข AND b.Detail NOT LIKE '%[DRAFT]%' เข้าไป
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
                <option value="newest" <?php if ($sort == 'newest') echo 'selected'; ?>>มาใหม่ล่าสุด</option>
                <option value="price_high" <?php if ($sort == 'price_high') echo 'selected'; ?>>ราคา แพง-ถูก</option>
                <option value="price_low" <?php if ($sort == 'price_low') echo 'selected'; ?>>ราคา ถูก-แพง</option>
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
                    <p class="text-xs text-gray-500 mb-2">สินค้าคงเหลือ: <span class="font-bold text-[#557251]"><?php echo $book['Stock_Remain']; ?></span> เล่ม</p>
                    <div class="flex items-center justify-between">
                      <p class="text-lg font-black text-[#557251]">฿<?php echo $price; ?></p>

                      <?php if ($book['Stock_Remain'] > 0): ?>
                        <button onclick="addToCart(<?php echo $book['Book_ID']; ?>, this)"
                          class="relative z-10 p-2 rounded-xl bg-[#557251] text-white hover:bg-[#445b41] transition shadow-md shadow-emerald-900/10 active:scale-90 cursor-pointer">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                          </svg>
                        </button>
                      <?php else: ?>
                        <button disabled class="relative z-10 p-2 rounded-xl bg-gray-300 text-gray-500 cursor-not-allowed shadow-none">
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
          <div class="mt-12 flex flex-col sm:flex-row items-center justify-center gap-6 select-none pb-8">

            <div class="flex items-center gap-1">
              <?php
              // เตรียม Query Params (id, sort) ให้ติดไปกับลิงก์
              $query_params = "&id=" . urlencode($cat_id) . "&sort=" . urlencode($sort);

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

            <div class="flex items-center border-l-2 pl-6 border-gray-100 h-6">
              <form action="" method="GET" class="flex items-center gap-3">
                <span class="text-sm text-gray-400 font-medium">Go to page</span>

                <input type="hidden" name="id" value="<?php echo $cat_id; ?>">
                <input type="hidden" name="sort" value="<?php echo $sort; ?>">

                <div class="relative">
                  <input type="number" name="page" min="1" max="<?php echo $total_pages; ?>"
                    class="w-16 pl-3 pr-2 py-1.5 border border-gray-200 rounded-lg text-center text-sm font-medium text-gray-700 focus:ring-2 focus:ring-[#557251] focus:border-[#557251] outline-none transition shadow-sm"
                    placeholder="<?php echo $page; ?>">
                </div>
              </form>
            </div>

          </div>
        <?php endif; ?>


      </section>
    </div>
  </main>
  <?php require_once 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    // ฟังก์ชันเพิ่มสินค้า + Animation รูปบิน
    function addToCart(bookId, btnElement) {
      // 1. ส่วน Animation รูปบิน -------------------------
      const card = btnElement.closest('.group'); // หาการ์ดสินค้า
      const img = card ? card.querySelector('img') : null; // หารูปในการ์ด
      const cartIcon = document.getElementById('cart-icon'); // หาไอคอนตะกร้า (ใน Header)

      let flyImg = null;
      if (img && cartIcon) {
        // สร้างรูปจำลอง
        flyImg = img.cloneNode();
        flyImg.classList.add('fly-img');

        // กำหนดตำแหน่งเริ่มต้น (ที่รูปสินค้า)
        const imgRect = img.getBoundingClientRect();
        flyImg.style.top = imgRect.top + 'px';
        flyImg.style.left = imgRect.left + 'px';
        flyImg.style.width = imgRect.width + 'px';
        flyImg.style.height = imgRect.height + 'px';
        flyImg.style.position = 'fixed';
        flyImg.style.zIndex = '9999';
        flyImg.style.borderRadius = '50%';
        flyImg.style.transition = 'all 0.8s cubic-bezier(0.19, 1, 0.22, 1)'; // Effect บิน

        document.body.appendChild(flyImg);

        // สั่งให้บินไปหาตะกร้า
        setTimeout(() => {
          const cartRect = cartIcon.getBoundingClientRect();
          flyImg.style.top = (cartRect.top + 10) + 'px'; // ปรับตำแหน่งให้ตรงกลางไอคอน
          flyImg.style.left = (cartRect.left + 10) + 'px';
          flyImg.style.width = '20px';
          flyImg.style.height = '20px';
          flyImg.style.opacity = '0.5';
        }, 10);
      }
      // ------------------------------------------------

      // 2. ส่วนส่งข้อมูลไป Backend (AJAX) ----------------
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
          // ลบรูปที่บินเสร็จแล้ว
          if (flyImg) setTimeout(() => flyImg.remove(), 800);

          if (data.status === 'success') {
            // อัปเดตตัวเลขจุดแดง
            const countBadge = document.getElementById('cart-count');
            if (countBadge) {
              countBadge.innerText = data.cart_count;
              countBadge.classList.remove('hidden');
            }

            // อัปเดตรายการใน Dropdown (ถ้ามี)
            const dropdownList = document.getElementById('cart-dropdown-list');
            if (dropdownList && data.cart_html) {
              dropdownList.innerHTML = data.cart_html;
            }

            // แจ้งเตือนมุมขวาบน
            const Toast = Swal.mixin({
              toast: true,
              position: 'top-end',
              showConfirmButton: false,
              timer: 1500,
              timerProgressBar: true
            })
            Toast.fire({
              icon: 'success',
              title: 'เพิ่มลงตะกร้าแล้ว'
            });

          } else if (data.status === 'not_login') {
            // ฟังก์ชันแจ้งเตือน Login (ถ้ายังไม่มีให้สร้างเพิ่ม)
            Swal.fire({
              title: 'กรุณาเข้าสู่ระบบ',
              text: "คุณต้องเข้าสู่ระบบก่อนซื้อสินค้า",
              icon: 'warning',
              confirmButtonText: 'ตกลง'
            }).then(() => {
              window.location.href = 'login.php';
            });
          } else {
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
  </script>
</body>

</html>