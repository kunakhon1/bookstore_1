<?php
session_start();
require_once 'connect.php';

// 1. เช็ค Login
if (!isset($_SESSION['customer_id'])) {
    if (isset($_POST['action']) && $_POST['action'] === 'ajax_add') {
        echo json_encode(['status' => 'not_login', 'message' => 'กรุณาเข้าสู่ระบบก่อนหยิบสินค้า']);
    } else {
        echo "<script>alert('กรุณาเข้าสู่ระบบก่อน'); window.location='login.php';</script>";
    }
    exit();
}

$customer_id = $_SESSION['customer_id'];
$is_ajax = isset($_POST['action']) && $_POST['action'] === 'ajax_add';

// รับค่า
if (isset($_POST['book_id'])) {
    $book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
} elseif (isset($_GET['id'])) {
    $book_id = mysqli_real_escape_string($conn, $_GET['id']);
    $quantity = 1;
} else {
    header('Location: index.php');
    exit();
}

// 2. ดึงข้อมูลสินค้า (เช็คสต็อก)
$sql_book = "SELECT Stock_Remain FROM book WHERE Book_ID = '$book_id'";
$res_book = mysqli_query($conn, $sql_book);
$book = mysqli_fetch_assoc($res_book);

if (!$book) {
    if ($is_ajax) echo json_encode(['status' => 'error', 'message' => 'ไม่พบสินค้า']);
    else echo "<script>alert('ไม่พบสินค้า'); window.history.back();</script>";
    exit();
}

$current_stock = $book['Stock_Remain'];

// 3. หา Cart_ID ของลูกค้า
$sql_cart = "SELECT Cart_ID FROM cart WHERE Customer_ID = '$customer_id' LIMIT 1";
$res_cart = mysqli_query($conn, $sql_cart);

if (mysqli_num_rows($res_cart) > 0) {
    $row_cart = mysqli_fetch_assoc($res_cart);
    $cart_id = $row_cart['Cart_ID'];
} else {
    $sql_new_cart = "INSERT INTO cart (Customer_ID) VALUES ('$customer_id')";
    mysqli_query($conn, $sql_new_cart);
    $cart_id = mysqli_insert_id($conn);
}

// 4. อัปเดตสินค้าในตะกร้า
$sql_check = "SELECT * FROM cart_detail WHERE Cart_ID = '$cart_id' AND Book_ID = '$book_id'";
$res_check = mysqli_query($conn, $sql_check);

if (mysqli_num_rows($res_check) > 0) {
    $row_detail = mysqli_fetch_assoc($res_check);
    $new_qty = $row_detail['Quantity'] + $quantity;
    
    if ($new_qty > $current_stock) {
        $msg = 'สินค้ามีจำนวนจำกัด (เหลือ ' . $current_stock . ' ชิ้น)';
        if ($is_ajax) echo json_encode(['status' => 'error', 'message' => $msg]);
        else echo "<script>alert('$msg'); window.history.back();</script>";
        exit();
    }

    $sql_update = "UPDATE cart_detail SET Quantity = '$new_qty' WHERE Cart_ID = '$cart_id' AND Book_ID = '$book_id'";
    mysqli_query($conn, $sql_update);
} else {
    if ($quantity > $current_stock) {
        $msg = 'สินค้าหมด';
        if ($is_ajax) echo json_encode(['status' => 'error', 'message' => $msg]);
        else echo "<script>alert('$msg'); window.history.back();</script>";
        exit();
    }
    $sql_insert = "INSERT INTO cart_detail (Cart_ID, Book_ID, Quantity) VALUES ('$cart_id', '$book_id', '$quantity')";
    mysqli_query($conn, $sql_insert);
}

// ✅✅✅ ส่วนสำคัญ: สร้าง HTML ของ Dropdown ใหม่เพื่อส่งกลับไป ✅✅✅
$cart_html = '';
$sql_cart_items = "SELECT b.Book_ID, b.Book_Name, b.Cover, cd.Quantity,
                   (SELECT Price FROM history_price WHERE Book_ID = b.Book_ID ORDER BY Status_date DESC LIMIT 1) as Price 
                   FROM cart_detail cd
                   JOIN cart c ON cd.Cart_ID = c.Cart_ID
                   JOIN book b ON cd.Book_ID = b.Book_ID
                   WHERE c.Customer_ID = '$customer_id'";
$res_cart_items = mysqli_query($conn, $sql_cart_items);

if (mysqli_num_rows($res_cart_items) > 0) {
    while ($row = mysqli_fetch_assoc($res_cart_items)) {
        $qty = $row['Quantity'];
        $price = $row['Price'] ? $row['Price'] : 0;
        
        // HTML ของแต่ละรายการ (Format เดิมของคุณ)
        $cart_html .= '<div class="flex items-start gap-3 p-2 hover:bg-gray-50 rounded-lg transition">';
        $cart_html .= '<div class="w-12 h-16 flex-shrink-0 bg-gray-200 rounded overflow-hidden">';
        $cart_html .= '<img src="uploads/' . $row['Cover'] . '" class="w-full h-full object-cover">';
        $cart_html .= '</div>';
        $cart_html .= '<div class="flex-1 min-w-0">';
        $cart_html .= '<p class="text-xs font-bold text-gray-900 truncate">' . $row['Book_Name'] . '</p>';
        $cart_html .= '<p class="text-[10px] text-gray-500">รหัสสินค้า: ' . str_pad($row['Book_ID'], 4, '0', STR_PAD_LEFT) . '</p>';
        $cart_html .= '<p class="text-xs mt-1 text-gray-500">จำนวน: <span class="font-bold text-[#557251]">' . $qty . '</span></p>';
        $cart_html .= '</div>';
        $cart_html .= '<div class="text-right">';
        $cart_html .= '<p class="text-xs font-bold text-gray-900">฿' . number_format($price * $qty) . '</p>';
        $cart_html .= '<button onclick="confirmDelete(event, \'cart_delete.php?id=' . $row['Book_ID'] . '\')" class="text-[10px] text-red-400 hover:text-red-600 block mt-2 ml-auto">';
        $cart_html .= '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">';
        $cart_html .= '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>';
        $cart_html .= '</button></div></div>';
    }
} else {
    $cart_html = '<p class="text-center text-xs text-gray-400 py-6">ไม่มีสินค้าในตะกร้า</p>';
}

// นับจำนวนรวมล่าสุด
$sql_count = "SELECT SUM(Quantity) as total FROM cart_detail WHERE Cart_ID = '$cart_id'";
$res_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($res_count);
$latest_count = $row_count['total'] ? $row_count['total'] : 0;

if ($is_ajax) {
    echo json_encode([
        'status' => 'success', 
        'message' => 'เพิ่มลงตะกร้าเรียบร้อย',
        'cart_count' => $latest_count,
        'cart_html' => $cart_html // ส่ง HTML กลับไป
    ]);
} else {
    header('Location: cart.php'); 
}
?>