<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION['is_admin'])) {
    header('location: admin_login.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. ดึงข้อมูลรายละเอียดเดิมออกมาก่อน
    $sql_get = "SELECT Detail FROM book WHERE Book_ID = '$id'";
    $res = mysqli_query($conn, $sql_get);
    $row = mysqli_fetch_assoc($res);
    $current_detail = $row['Detail'];

    // 2. เช็คว่ามีคำว่า [DRAFT] ไหม
    if (strpos($current_detail, '[DRAFT]') !== false) {
        // มีคำนี้อยู่ -> ลบออก (เพื่อเผยแพร่)
        $new_detail = str_replace(" [DRAFT]", "", $current_detail);
        $new_detail = str_replace("[DRAFT]", "", $new_detail); // กันเหนียว
    } else {
        // ไม่มีคำนี้ -> เติมใส่ (เพื่อซ่อน)
        $new_detail = $current_detail . " [DRAFT]";
    }

    // 3. อัปเดตกลับลง Database
    $new_detail = mysqli_real_escape_string($conn, $new_detail);
    $sql_update = "UPDATE book SET Detail = '$new_detail' WHERE Book_ID = '$id'";
    mysqli_query($conn, $sql_update);

    header("location: admin_product_list.php");
}
