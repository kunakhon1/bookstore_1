<?php
session_start();
require_once 'connect.php'; // ✅ เรียกฐานข้อมูล
header('Content-Type: application/json');

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณาเข้าสู่ระบบ']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ids'])) {
    $ids = $_POST['ids']; // รับค่าเป็น Array IDs เช่น [1, 2, 5]
    $customer_id = $_SESSION['customer_id'];

    if (is_array($ids) && count($ids) > 0) {
        // แปลง Array เป็น string เพื่อใช้ใน SQL IN (...)
        $ids_string = implode(',', array_map('intval', $ids));

        // สั่งลบทีเดียวหลายรายการ
        $sql = "DELETE cd FROM cart_detail cd 
                JOIN cart c ON cd.Cart_ID = c.Cart_ID 
                WHERE c.Customer_ID = '$customer_id' AND cd.Book_ID IN ($ids_string)";
        
        if (mysqli_query($conn, $sql)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . mysqli_error($conn)]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'ไม่พบข้อมูลที่เลือก']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request']);
}
?>