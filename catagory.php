<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Catagory</title>
    <link href="./src/output.css" rel="stylesheet" />
  </head>
  <body>
  <?php require_once 'connect.php'; ?>


    <div class="bg-gray-50 min-h-screen">
      <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-8">
          <aside class="w-full lg:w-64 flex-shrink-0">
            <div
              class="sticky top-24 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
              <div class="bg-[#557251] p-4">
                <h3 class="font-bold text-white flex items-center gap-2">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16" />
                  </svg>
                  หมวดหมู่ทั้งหมด
                </h3>
              </div>
              <nav class="p-2">
                <a
                  href="#"
                  class="flex items-center px-4 py-3 text-sm font-bold bg-emerald-50 text-[#557251] rounded-xl transition">
                  วรรณกรรม
                </a>
                <a
                  href="#"
                  class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-[#557251] rounded-xl transition">
                  จิตวิทยาพัฒนาตนเอง
                </a>
                <a
                  href="#"
                  class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-[#557251] rounded-xl transition">
                  บริหาร / ธุรกิจ
                </a>
                <a
                  href="#"
                  class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-[#557251] rounded-xl transition">
                  ประวัติศาสตร์
                </a>
                <a
                  href="#"
                  class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-[#557251] rounded-xl transition">
                  คอมพิวเตอร์ / เทคโนโลยี
                </a>
                <a
                  href="#"
                  class="flex items-center px-4 py-3 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-[#557251] rounded-xl transition">
                  การ์ตูน / มังงะ
                </a>
              </nav>
            </div>
          </aside>

          <section class="flex-1">
            <div class="mb-8 flex items-center gap-4">
              <a
                href="index.html"
                class="p-2 hover:bg-gray-200 rounded-full transition text-gray-600">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  class="h-6 w-6"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  stroke-width="2.5">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
              </a>
              <h1 class="text-3xl font-black text-gray-900 tracking-tight">
                วรรณกรรม
              </h1>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
              <div
                class="bg-white p-4 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-50 hover:shadow-xl transition-shadow duration-300 group">
                <div
                  class="aspect-[3/4] w-full bg-gray-100 rounded-2xl overflow-hidden mb-4">
                  <img
                    src="https://via.placeholder.com/300x400"
                    alt="Book Cover"
                    class="w-full h-full object-cover" />
                </div>
                <h2 class="text-sm font-bold text-gray-800 line-clamp-1">
                  ชื่อหนังสือ
                </h2>
                <div class="mt-2 flex items-center justify-between">
                  <span class="text-lg font-black text-[#557251]">฿ 230</span>
                  <button
                    class="p-2 text-gray-400 hover:text-[#557251] hover:bg-emerald-50 rounded-xl transition">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      class="h-6 w-6"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                      stroke-width="2">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                  </button>
                </div>
              </div>

              <div
                class="bg-white p-4 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-50 hover:shadow-xl transition-shadow duration-300">
                <div
                  class="aspect-[3/4] w-full bg-gray-100 rounded-2xl overflow-hidden mb-4"></div>
                <h2 class="text-sm font-bold text-gray-800">ชื่อหนังสือ</h2>
                <div class="mt-2 flex items-center justify-between">
                  <span class="text-lg font-black text-[#557251]">฿ 180</span>
                  <button
                    class="p-2 text-gray-400 hover:text-[#557251] hover:bg-emerald-50 rounded-xl transition">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      class="h-6 w-6"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                      stroke-width="2">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          </section>
        </div>
      </main>
    </div>
  </body>
</html>
