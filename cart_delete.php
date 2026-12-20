<?php
session_start();
require_once 'connect.php'; // ✅ ต้องเรียก connect.php เพื่อใช้ Database

if (isset($_GET['id']) && isset($_SESSION['customer_id'])) {
    $book_id = mysqli_real_escape_string($conn, $_GET['id']);
    $customer_id = $_SESSION['customer_id'];

    // สั่งลบข้อมูลออกจากตาราง cart_detail โดยเช็คว่าเป็นตะกร้าของลูกค้าคนนี้จริง
    $sql = "DELETE cd FROM cart_detail cd 
            JOIN cart c ON cd.Cart_ID = c.Cart_ID 
            WHERE c.Customer_ID = '$customer_id' AND cd.Book_ID = '$book_id'";
    
    mysqli_query($conn, $sql);
}

// ลบเสร็จแล้วให้เด้งกลับไปหน้าเดิม
if (isset($_SERVER['HTTP_REFERER'])) {
    header('Location: ' . $_SERVER['HTTP_REFERER']);
} else {
    header('Location: cart.php');
}
exit();
?>