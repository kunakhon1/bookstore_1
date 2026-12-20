<?php
session_start();
require_once 'connect.php';

// เช็คสิทธิ์ Admin
if (!isset($_SESSION['is_admin']) || !isset($_POST['btn_update'])) {
    header('location: admin_product_list.php');
    exit();
}

// รับค่า ID
$id = mysqli_real_escape_string($conn, $_POST['Book_ID']);

// -----------------------------------------------------------
// 1. ✅ ระบบทำความสะอาดชื่อ (Clean Name)
// -----------------------------------------------------------
$raw_name = trim($_POST['Book_Name']);          // ตัดหน้า-หลัง
$clean_name = preg_replace('/\s+/', ' ', $raw_name); // ยุบช่องว่างตรงกลางเหลือ 1 เคาะ
$book_name = mysqli_real_escape_string($conn, $clean_name);

// รับค่าอื่นๆ และป้องกัน SQL Injection
$author = mysqli_real_escape_string($conn, $_POST['Author']);
$publisher = mysqli_real_escape_string($conn, $_POST['Publisher']);
$cat_id = mysqli_real_escape_string($conn, $_POST['Catagory_ID']);
$stock = mysqli_real_escape_string($conn, $_POST['Stock_Remain']);
$price = mysqli_real_escape_string($conn, $_POST['Price']);
$status = $_POST['Status']; // 'publish' หรือ 'draft'
$detail_raw = $_POST['Detail']; 

// -----------------------------------------------------------
// 2. ✅ ระบบเช็คชื่อซ้ำ (สูตรเข้มข้น: ตัดช่องว่างเทียบ)
// -----------------------------------------------------------
// สร้างชื่อสำหรับเช็ค (ลบเว้นวรรคทิ้ง)
$name_for_check = str_replace(' ', '', $clean_name); // $clean_name มาจากส่วนที่ 1 ด้านบน
$name_for_check = mysqli_real_escape_string($conn, $name_for_check);

// SQL: เช็คชื่อซ้ำ โดยต้องไม่นับ ID ของตัวเอง (AND Book_ID != '$id')
$check_sql = "SELECT Book_Name FROM book WHERE REPLACE(Book_Name, ' ', '') = '$name_for_check' AND Book_ID != '$id'";
$check_result = mysqli_query($conn, $check_sql);

if (mysqli_num_rows($check_result) > 0) {
    $row_dup = mysqli_fetch_assoc($check_result);
    $existing_name = $row_dup['Book_Name'];
    echo "<script>
            alert('❌ แก้ไขไม่ได้! ชื่อ \"$existing_name\" มีอยู่แล้วในระบบ (ซ้ำกับเล่มอื่น)');
            window.history.back();
          </script>";
    exit();
}

// -----------------------------------------------------------
// 3. จัดการสถานะ Draft/Publish
// -----------------------------------------------------------
if ($status == 'draft') {
    // ถ้าเลือก Draft: เติม [DRAFT] ถ้ายังไม่มี
    if (strpos($detail_raw, '[DRAFT]') === false) {
        $detail_raw .= " [DRAFT]";
    }
} else {
    // ถ้าเลือก Publish: ลบ [DRAFT] ออกทั้งหมด
    $detail_raw = str_replace(" [DRAFT]", "", $detail_raw);
    $detail_raw = str_replace("[DRAFT]", "", $detail_raw);
}
$detail = mysqli_real_escape_string($conn, $detail_raw);

// -----------------------------------------------------------
// 4. จัดการรูปภาพ (ลบรูปเก่าเมื่ออัปรูปใหม่)
// -----------------------------------------------------------
$cover = $_POST['Old_Cover']; // ค่าเริ่มต้นคือรูปเดิม

if (isset($_FILES['Cover']['name']) && $_FILES['Cover']['name'] != "") {
    $img_name = $_FILES['Cover']['name'];
    $tmp_name = $_FILES['Cover']['tmp_name'];
    $img_ex = pathinfo($img_name, PATHINFO_EXTENSION);
    $new_name = "img_" . uniqid() . "." . $img_ex;

    // อัปโหลดรูปใหม่
    if (move_uploaded_file($tmp_name, "uploads/" . $new_name)) {
        // ลบรูปเก่าทิ้ง (เพื่อไม่ให้ขยะรก Server)
        $old_cover_path = "uploads/" . $_POST['Old_Cover'];
        if (file_exists($old_cover_path) && !empty($_POST['Old_Cover'])) {
            unlink($old_cover_path); 
        }
        $cover = $new_name; // อัปเดตชื่อรูปในตัวแปร
    }
}

// -----------------------------------------------------------
// 5. อัปเดตข้อมูลลงฐานข้อมูล
// -----------------------------------------------------------
$sql_update = "UPDATE book SET 
               Book_Name = '$book_name',
               Author = '$author',
               Publisher = '$publisher',
               Detail = '$detail',
               Catagory_ID = '$cat_id',
               Stock_Remain = '$stock',
               Cover = '$cover'
               WHERE Book_ID = '$id'";

if (mysqli_query($conn, $sql_update)) {

    // 6. เช็คราคาว่าเปลี่ยนไหม? ถ้าเปลี่ยนให้เพิ่มลง history_price
    $sql_check_price = "SELECT Price FROM history_price WHERE Book_ID = '$id' ORDER BY Status_date DESC LIMIT 1";
    $res_check = mysqli_query($conn, $sql_check_price);
    $row_check = mysqli_fetch_assoc($res_check);
    $old_price = $row_check ? $row_check['Price'] : 0;

    if ($price != $old_price) {
        $sql_new_price = "INSERT INTO history_price (Book_ID, Price, Status_date) VALUES ('$id', '$price', NOW())";
        mysqli_query($conn, $sql_new_price);
    }

    echo "<script>alert('แก้ไขข้อมูลเรียบร้อยแล้ว'); window.location='admin_product_list.php';</script>";
} else {
    echo "Error updating record: " . mysqli_error($conn);
}
?>