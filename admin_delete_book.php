<?php
session_start();
require_once 'connect.php';

// 1. เช็คสิทธิ์ Admin
if (!isset($_SESSION['is_admin'])) {
    header('location: admin_login.php');
    exit();
}

// 2. รับค่า ID
if (isset($_GET['id'])) {
    $book_id = mysqli_real_escape_string($conn, $_GET['id']);

    // --- 🛑 เช็คก่อนว่าหนังสือนั้นเคยมีคน "สั่งซื้อ" ไปหรือยัง? ---
    // ถ้ามีใน order_detail ห้ามลบเด็ดขาด ไม่งั้นประวัติการสั่งซื้อจะพัง
    $check_order = mysqli_query($conn, "SELECT * FROM order_detail WHERE Book_ID = '$book_id'");
    if (mysqli_num_rows($check_order) > 0) {
        echo "<script>
            alert('❌ ไม่สามารถลบได้ เนื่องจากสินค้านี้มีประวัติการสั่งซื้อแล้ว\\n(แนะนำให้แก้ไขสถานะเป็น \"ฉบับร่าง\" หรือซ่อนแทน)');
            window.location='admin_product_list.php';
        </script>";
        exit();
    }

    // 3. ดึงชื่อรูปภาพมาเก็บไว้ก่อน (เพื่อจะลบไฟล์รูป)
    $sql_get_img = "SELECT Cover FROM book WHERE Book_ID = '$book_id'";
    $res_img = mysqli_query($conn, $sql_get_img);
    $row_img = mysqli_fetch_assoc($res_img);
    $cover_img = $row_img['Cover'];

    // 4. เริ่มการลบ (ต้องลบตารางลูกก่อน)
    // ลบราคาประวัติ (history_price)
    mysqli_query($conn, "DELETE FROM history_price WHERE Book_ID = '$book_id'");
    
    // ลบออกจากตะกร้าลูกค้า (cart_detail) ที่ยังไม่ได้จ่ายเงิน
    mysqli_query($conn, "DELETE FROM cart_detail WHERE Book_ID = '$book_id'");

    // 5. ลบข้อมูลหนังสือจริง (book)
    $sql_delete = "DELETE FROM book WHERE Book_ID = '$book_id'";
    
    if (mysqli_query($conn, $sql_delete)) {
        // 6. ลบไฟล์รูปภาพออกจากโฟลเดอร์ uploads (ถ้ามี)
        if ($cover_img != "" && file_exists("uploads/" . $cover_img)) {
            unlink("uploads/" . $cover_img);
        }

        echo "<script>alert('✅ ลบสินค้าเรียบร้อยแล้ว'); window.location='admin_product_list.php';</script>";
    } else {
        echo "<script>alert('Error: ลบไม่สำเร็จ " . mysqli_error($conn) . "'); window.location='admin_product_list.php';</script>";
    }

} else {
    header('location: admin_product_list.php');
}
?>