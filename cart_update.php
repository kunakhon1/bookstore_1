<?php
session_start();
require_once 'connect.php';

if (isset($_POST['id']) && isset($_POST['action']) && isset($_SESSION['customer_id'])) {
    $book_id = mysqli_real_escape_string($conn, $_POST['id']);
    $action = $_POST['action'];
    $customer_id = $_SESSION['customer_id'];

    // หาตะกร้า
    $sql_find = "SELECT cd.Cart_ID, cd.Quantity, b.Stock_Remain
                 FROM cart_detail cd
                 JOIN cart c ON cd.Cart_ID = c.Cart_ID
                 JOIN book b ON cd.Book_ID = b.Book_ID
                 WHERE c.Customer_ID = '$customer_id' AND cd.Book_ID = '$book_id'";
    
    $result = mysqli_query($conn, $sql_find);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $new_qty = $row['Quantity']; // ใช้ Quantity
        $stock = $row['Stock_Remain'];
        $cart_id = $row['Cart_ID'];

        if ($action == 'increase') {
            $new_qty++;
        } elseif ($action == 'decrease') {
            if ($new_qty > 1) $new_qty--;
        } elseif ($action == 'set_qty' && isset($_POST['qty'])) {
            $req_qty = (int)$_POST['qty'];
            if ($req_qty >= 1) $new_qty = $req_qty;
        }

        if ($new_qty > $stock) {
            $new_qty = $stock;
        }

        // อัปเดตแค่ Quantity
        $sql_update = "UPDATE cart_detail SET Quantity = '$new_qty' 
                       WHERE Cart_ID = '$cart_id' AND Book_ID = '$book_id'";
        mysqli_query($conn, $sql_update);
    }
}
echo json_encode(['status' => 'success']);
?>