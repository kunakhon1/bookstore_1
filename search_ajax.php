<?php
require_once 'connect.php';

if (isset($_POST['keyword'])) {
    $keyword = mysqli_real_escape_string($conn, $_POST['keyword']);

    if (!empty($keyword)) {
        // ค้นหาหนังสือที่มีชื่อคล้ายกับคำที่พิมพ์ (จำกัด 5 รายการ)
        $sql = "SELECT Book_ID, Book_Name, Cover FROM book WHERE Book_Name LIKE '%$keyword%' LIMIT 5";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            echo '<div class="bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">';
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<a href="book_detail.php?id=' . $row['Book_ID'] . '" class="flex items-center gap-4 p-3 hover:bg-emerald-50 transition border-b border-gray-50 last:border-none group">';

                // รูปปกหนังสือ
                echo '<div class="w-10 h-14 flex-shrink-0 rounded-md overflow-hidden shadow-sm">';
                echo '<img src="uploads/' . $row['Cover'] . '" alt="' . $row['Book_Name'] . '" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">';
                echo '</div>';

                // ชื่อหนังสือ
                echo '<div class="flex-1 min-w-0">';
                echo '<p class="text-sm font-medium text-gray-900 truncate group-hover:text-[#557251]">' . $row['Book_Name'] . '</p>';
                echo '</div>';

                echo '</a>';
            }
            // ปุ่มดูทั้งหมด
            echo '<a href="search.php?q=' . $keyword . '" class="block text-center text-xs font-bold text-[#557251] bg-gray-50 py-2 hover:bg-gray-100 transition">ดูผลการค้นหาทั้งหมด</a>';
            echo '</div>';
        } else {
            echo '<div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-4 text-center text-sm text-gray-500">ไม่พบหนังสือที่ค้นหา</div>';
        }
    }
}
