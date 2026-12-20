<?php
session_start();
require_once 'connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['customer_id'])) exit(json_encode(['status' => 'error', 'message' => 'กรุณาเข้าสู่ระบบ']));
if (!isset($_POST['selected_books'])) exit(json_encode(['status' => 'error', 'message' => 'ไม่พบสินค้า']));

$customer_id = $_SESSION['customer_id'];
$selected_ids = $_POST['selected_books']; 
$ids_string = implode(',', array_map('intval', $selected_ids));

mysqli_begin_transaction($conn);

try {
    // 1. ดึงจาก cart_detail (ใช้ Quantity)
    $sql_cart = "SELECT cd.Book_ID, cd.Quantity, b.Stock_Remain,
                 (SELECT Price FROM history_price WHERE Book_ID = b.Book_ID ORDER BY History_Price_ID DESC LIMIT 1) as Current_Price
                 FROM cart_detail cd
                 JOIN cart c ON cd.Cart_ID = c.Cart_ID
                 JOIN book b ON cd.Book_ID = b.Book_ID
                 WHERE c.Customer_ID = '$customer_id' AND cd.Book_ID IN ($ids_string)";
    
    $result = mysqli_query($conn, $sql_cart);
    
    if (mysqli_num_rows($result) == 0) throw new Exception("สินค้าในตะกร้าไม่ถูกต้อง");

    $grand_total = 0;
    $order_items = [];

    while ($row = mysqli_fetch_assoc($result)) {
        if ($row['Quantity'] > $row['Stock_Remain']) { // เช็ค Quantity
            throw new Exception("สินค้า ID {$row['Book_ID']} มีไม่พอ");
        }
        
        $line_total = $row['Quantity'] * $row['Current_Price'];
        $grand_total += $line_total;
        
        $order_items[] = [
            'book_id' => $row['Book_ID'],
            'amount' => $row['Quantity'], // เก็บค่าไว้ใช้ (ใน PHP เราตั้งชื่อ key อะไรก็ได้)
            'price' => $line_total
        ];
    }

    // 2. สร้าง Order
    $sql_order = "INSERT INTO orders (Order_Date, Grand_Total, Customer_ID, Status) 
                  VALUES (NOW(), '$grand_total', '$customer_id', '1')";
    mysqli_query($conn, $sql_order);
    $order_id = mysqli_insert_id($conn);

    // 3. บันทึก Order Detail (ตารางนี้ใช้ Amount และ Total_Price)
    foreach ($order_items as $item) {
        $sql_detail = "INSERT INTO order_detail (Order_ID, Book_ID, Amount, Total_Price) 
                       VALUES ('$order_id', '{$item['book_id']}', '{$item['amount']}', '{$item['price']}')";
        mysqli_query($conn, $sql_detail);

        $sql_cut = "UPDATE book SET Stock_Remain = Stock_Remain - {$item['amount']} WHERE Book_ID = '{$item['book_id']}'";
        mysqli_query($conn, $sql_cut);
    }

    // 4. ลบออกจากตะกร้า
    $sql_get_cart = "SELECT Cart_ID FROM cart WHERE Customer_ID = '$customer_id' LIMIT 1";
    $res_get_cart = mysqli_query($conn, $sql_get_cart);
    $row_cart = mysqli_fetch_assoc($res_get_cart);
    
    if ($row_cart) {
        $cart_id = $row_cart['Cart_ID'];
        $sql_del = "DELETE FROM cart_detail WHERE Cart_ID = '$cart_id' AND Book_ID IN ($ids_string)";
        mysqli_query($conn, $sql_del);
    }

    mysqli_commit($conn);
    echo json_encode(['status' => 'success']);

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>