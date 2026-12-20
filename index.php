<?php
session_start();
require_once 'connect.php';
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BookStation - ร้านหนังสือออนไลน์</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <?php require_once __DIR__ . '/header.php'; ?>
  <style>
    body {
      font-family: 'Sarabun', sans-serif;
    }

    .scrollbar-hide::-webkit-scrollbar {
      display: none;
    }

    .scrollbar-hide {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }
  </style>
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

  


  <section class="relative isolate overflow-hidden py-24 sm:py-32 h-[500px] flex items-center">
    <img src="./img/booksection.jpg" alt="Background" class="absolute inset-0 -z-10 h-full w-full object-cover object-center">
    <div class="absolute inset-0 -z-10 bg-black/60"></div>
    <div class="mx-auto max-w-7xl px-6 lg:px-8 text-center">
      <div class="mx-auto max-w-2xl">
        <h1 class="text-4xl font-bold tracking-tight text-white sm:text-6xl drop-shadow-md">
          ค้นพบโลกใบใหม่ <br>
          <span class="text-emerald-400">ผ่านหน้ากระดาษ</span>
        </h1>
        <p class="mt-6 text-lg leading-8 text-gray-200 drop-shadow-sm">
          ยินดีต้อนรับสู่สังคมของคนรักการอ่าน BookStation
          แหล่งรวมหนังสือยอดนิยมทุกหมวดหมู่ที่คุณตามหา
        </p>
        <div class="mt-10 flex items-center justify-center gap-x-6">
          <a href="books_by_catagory.php?id=all" class="rounded-md bg-[#557251] px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#445b41] hover:scale-105 transition transform duration-200 border border-transparent">
            เริ่มสำรวจเลย
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-white py-16 sm:py-24">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
      <div class="flex items-end justify-between mb-10">
        <div>
          <h2 class="text-3xl font-bold tracking-tight text-gray-900">หนังสือมาใหม่แนะนำ</h2>
          <p class="mt-2 text-lg text-gray-600">สำรวจโลกแห่งการอ่านที่เราคัดสรรมาเพื่อคุณ</p>
        </div>
        <a href="books_by_catagory.php?id=all" class="hidden sm:block text-sm font-semibold text-[#557251] hover:text-[#445b41]">ดูทั้งหมด &rarr;</a>
      </div>

      <div class="grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
        <?php
        $sql_all = "SELECT b.*, c.Catagory_Name, 
            (SELECT hp.Price FROM history_price hp WHERE hp.Book_ID = b.Book_ID ORDER BY hp.Status_date DESC LIMIT 1) as Current_Price 
            FROM book b 
            LEFT JOIN catagory c ON b.Catagory_ID = c.Catagory_ID 
            WHERE b.Detail NOT LIKE '%[DRAFT]%'  /* ✅ เพิ่มเงื่อนไขกรองคำนี้ออก */
            ORDER BY b.Book_ID DESC LIMIT 4";

        $res_all = mysqli_query($conn, $sql_all);

        if (mysqli_num_rows($res_all) > 0) {
          while ($book = mysqli_fetch_assoc($res_all)) {
            $price = $book['Current_Price'] ? number_format($book['Current_Price'], 2) : "0.00";
        ?>
            <div class="group relative flex flex-col h-full bg-white rounded-2xl border border-gray-100 p-3 hover:shadow-xl transition-all duration-300">
              <div class="aspect-[3/4] w-full overflow-hidden rounded-xl bg-gray-100 group-hover:opacity-90 transition shadow-sm relative">
                <img src="uploads/<?php echo $book['Cover']; ?>" alt="<?php echo $book['Book_Name']; ?>" class="h-full w-full object-cover object-center transition duration-500 group-hover:scale-105">
                <span class="absolute top-2 left-2 bg-white/90 backdrop-blur-sm text-[#557251] text-[10px] font-bold px-2 py-1 rounded-lg shadow-sm">
                  <?php echo $book['Catagory_Name']; ?>
                </span>
              </div>

              <div class="mt-4 flex flex-col flex-1">
                <p class="text-[10px] text-gray-400 font-medium uppercase tracking-wider mb-1"><?php echo $book['Author']; ?></p>
                <h3 class="text-sm font-bold text-gray-900 line-clamp-2 min-h-[40px]">
                  <a href="book_detail.php?id=<?php echo $book['Book_ID']; ?>">
                    <span aria-hidden="true" class="absolute inset-0"></span>
                    <?php echo $book['Book_Name']; ?>
                  </a>
                </h3>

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
          echo "<p class='col-span-full text-center text-gray-400 py-10'>ยังไม่มีหนังสือในระบบ</p>";
        }
        ?>
      </div>
    </div>
  </section>

  <?php require_once __DIR__ . '/footer.php'; ?>

</body>

</html>