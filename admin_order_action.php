<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION['is_admin'])) {
    header('location: admin_login.php');
    exit();
}

// ------------------------------------------
// 1. กรณีเปลี่ยนสถานะ (Update Status) - จากหน้ารายละเอียด
// ------------------------------------------
if (isset($_POST['btn_update_status'])) {
    $order_id = mysqli_real_escape_string($conn, $_POST['Order_ID']);
    $status = mysqli_real_escape_string($conn, $_POST['Status']);

    // ถ้าแอดมินเลือกเปลี่ยนสถานะเป็น "ยกเลิก" (0) จาก Dropdown ให้เด้งไปทำระบบคืนสต็อก
    if ($status == '0') {
        header("location: admin_order_action.php?action=cancel&id=$order_id");
        exit();
    }

    $sql = "UPDATE orders SET Status = '$status' WHERE Order_ID = '$order_id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('อัปเดตสถานะเรียบร้อย'); window.location='admin_order_details.php?id=$order_id';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// ------------------------------------------
// 2. กรณีลบคำสั่งซื้อถาวร (Delete Order) - ลบทิ้งไปเลย
// ------------------------------------------
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $order_id = mysqli_real_escape_string($conn, $_GET['id']);

    mysqli_begin_transaction($conn);
    try {
        $sql_detail = "DELETE FROM order_detail WHERE Order_ID = '$order_id'";
        if (!mysqli_query($conn, $sql_detail)) throw new Exception("ลบรายละเอียดสินค้าไม่สำเร็จ");

        $sql_head = "DELETE FROM orders WHERE Order_ID = '$order_id'";
        if (!mysqli_query($conn, $sql_head)) throw new Exception("ลบคำสั่งซื้อไม่สำเร็จ");

        mysqli_commit($conn);
        echo "<script>alert('ลบคำสั่งซื้อเรียบร้อยแล้ว'); window.location='admin_orders.php';</script>";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "Error: " . $e->getMessage();
    }
}

// ------------------------------------------
// 3. ✅ กรณี "ยกเลิกออเดอร์ + คืนสต็อก" (Cancel Order)
// ------------------------------------------
if (isset($_GET['action']) && $_GET['action'] == 'cancel' && isset($_GET['id'])) {
    $order_id = mysqli_real_escape_string($conn, $_GET['id']);

    mysqli_begin_transaction($conn);
    try {
        // 3.1 เช็คก่อนว่าสถานะเดิมเป็น 0 (ยกเลิก) อยู่แล้วรึเปล่า (กันพลาดคืนสต็อกซ้ำ)
        $sql_check = "SELECT Status FROM orders WHERE Order_ID = '$order_id'";
        $res_check = mysqli_query($conn, $sql_check);
        $row_check = mysqli_fetch_assoc($res_check);

        if ($row_check['Status'] == '0') {
            throw new Exception("ออเดอร์นี้ถูกยกเลิกไปแล้ว ไม่สามารถยกเลิกซ้ำได้");
        }

        // 3.2 ดึงรายการสินค้าในออเดอร์มาคืนสต็อก
        $sql_items = "SELECT Book_ID, Amount FROM order_detail WHERE Order_ID = '$order_id'";
        $res_items = mysqli_query($conn, $sql_items);

        while ($item = mysqli_fetch_assoc($res_items)) {
            $book_id = $item['Book_ID'];
            $qty_return = $item['Amount'];

            // คืนสต็อก: Stock_Remain = Stock_Remain + จำนวนที่คืน
            $sql_restore = "UPDATE book SET Stock_Remain = Stock_Remain + $qty_return WHERE Book_ID = '$book_id'";
            if (!mysqli_query($conn, $sql_restore)) {
                throw new Exception("คืนสต็อกสินค้า ID $book_id ไม่สำเร็จ");
            }
        }

        // 3.3 เปลี่ยนสถานะเป็น 0 (ยกเลิก)
        $sql_update = "UPDATE orders SET Status = '0' WHERE Order_ID = '$order_id'";
        if (!mysqli_query($conn, $sql_update)) {
            throw new Exception("อัปเดตสถานะไม่สำเร็จ");
        }

        mysqli_commit($conn);
        
        // เด้งกลับไปหน้าก่อนหน้า (หรือหน้า admin_orders.php)
        echo "<script>
            alert('ยกเลิกออเดอร์และคืนสต็อกสินค้าเรียบร้อยแล้ว'); 
            window.location='admin_orders.php';
        </script>";

    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "<script>alert('เกิดข้อผิดพลาด: " . $e->getMessage() . "'); window.history.back();</script>";
    }
}
?>