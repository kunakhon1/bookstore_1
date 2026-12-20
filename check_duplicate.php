<?php
require_once 'connect.php';

if (isset($_POST['book_name'])) {
    $raw_name = trim($_POST['book_name']);
    
    // แปลงชื่อ: ตัดเว้นวรรคทิ้งให้หมดเพื่อเทียบ
    $clean_name = preg_replace('/\s+/', ' ', $raw_name); 
    $name_for_check = str_replace(' ', '', $clean_name);
    $name_for_check = mysqli_real_escape_string($conn, $name_for_check);

    // เริ่มสร้าง SQL เช็คชื่อ
    $sql = "SELECT Book_Name FROM book WHERE REPLACE(Book_Name, ' ', '') = '$name_for_check'";

    // 🔥 จุดสำคัญ: ถ้ามี book_id ส่งมาด้วย (คือการแก้ไข) ให้เพิ่มเงื่อนไข "ห้ามซ้ำกับคนอื่น แต่ซ้ำกับตัวเองได้"
    if (isset($_POST['book_id']) && $_POST['book_id'] != "") {
        $id = mysqli_real_escape_string($conn, $_POST['book_id']);
        $sql .= " AND Book_ID != '$id'";
    }

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "duplicate";
    } else {
        echo "ok";
    }
}
?>