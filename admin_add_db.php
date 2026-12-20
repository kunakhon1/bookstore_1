<?php
session_start();
require_once 'connect.php';

// เช็คว่ากดปุ่มเพิ่มมาจริงไหม
if (isset($_POST['btn_add'])) {
    
    // =========================================================
    // 1. รับค่าและทำความสะอาดชื่อ (Clean Data)
    // =========================================================
    $raw_name = trim($_POST['Book_Name']); // ตัดช่องว่างหน้า-หลังทิ้ง
    
    // 1.1 ชื่อสำหรับบันทึกลงฐานข้อมูล (เก็บแบบสวยๆ มีวรรค 1 เคาะ)
    // (เช่น " A  B " -> "A B")
    $clean_name_save = preg_replace('/\s+/', ' ', $raw_name); 
    
    // 1.2 ชื่อสำหรับ "เช็คซ้ำ" (ลบเว้นวรรคทิ้งให้หมดเกลี้ยง เพื่อเทียบ)
    // (เช่น "มหาเวทย์ผนึกมาร เล่ม 21" -> "มหาเวทย์ผนึกมารเล่ม21")
    $name_for_check = str_replace(' ', '', $clean_name_save);

    // Escape String เพื่อความปลอดภัย (กัน SQL Injection)
    $book_name = mysqli_real_escape_string($conn, $clean_name_save);
    $name_check_esc = mysqli_real_escape_string($conn, $name_for_check);
    
    $author    = mysqli_real_escape_string($conn, $_POST['Author']);
    $publisher = mysqli_real_escape_string($conn, $_POST['Publisher']);
    $cat_id    = mysqli_real_escape_string($conn, $_POST['Catagory_ID']);
    $price     = mysqli_real_escape_string($conn, $_POST['Price']);
    $stock     = mysqli_real_escape_string($conn, $_POST['Stock_Remain']);
    $detail    = mysqli_real_escape_string($conn, $_POST['Detail']);

    // =========================================================
    // 2. เช็คชื่อซ้ำ (สูตรเข้มข้น: ตัดช่องว่างเทียบกัน)
    // =========================================================
    // ใช้คำสั่ง SQL: REPLACE(Book_Name, ' ', '') เพื่อลบวรรคใน DB ออกมาเทียบกับ $name_check_esc
    $check_sql = "SELECT Book_Name FROM book WHERE REPLACE(Book_Name, ' ', '') = '$name_check_esc'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        // ดึงชื่อที่มีอยู่จริงมาโชว์ให้ดู
        $row_dup = mysqli_fetch_assoc($check_result);
        $existing_name = $row_dup['Book_Name'];
        
        echo "<script>
                alert('❌ เพิ่มไม่ได้! มีหนังสือชื่อ \"$existing_name\" ในระบบแล้ว\\n(ระบบตรวจสอบพบว่าชื่อซ้ำกัน แม้จะเว้นวรรคต่างกัน)');
                window.history.back();
              </script>";
        exit();
    }

    // =========================================================
    // 3. จัดการอัปโหลดรูปภาพ
    // =========================================================
    $new_img_name = "";
    if (isset($_FILES['Cover']['name']) && $_FILES['Cover']['name'] != "") {
        $img_name = $_FILES['Cover']['name'];
        $tmp_name = $_FILES['Cover']['tmp_name'];
        
        // แยกนามสกุลไฟล์
        $img_ex = pathinfo($img_name, PATHINFO_EXTENSION);
        // ตั้งชื่อไฟล์ใหม่กันซ้ำ: img_สุ่มตัวเลข.นามสกุล
        $new_img_name = "img_" . uniqid() . "." . $img_ex;
        
        // อัปโหลดลงโฟลเดอร์ uploads/
        move_uploaded_file($tmp_name, "uploads/" . $new_img_name);
    }

    // =========================================================
    // 4. บันทึกลงฐานข้อมูล
    // =========================================================
    // 4.1 บันทึกข้อมูลหนังสือ
    $sql_insert = "INSERT INTO book (Book_Name, Author, Publisher, Detail, Catagory_ID, Stock_Remain, Cover) 
                   VALUES ('$book_name', '$author', '$publisher', '$detail', '$cat_id', '$stock', '$new_img_name')";

    if (mysqli_query($conn, $sql_insert)) {
        // ดึง ID ของหนังสือที่เพิ่งเพิ่มล่าสุด
        $book_id = mysqli_insert_id($conn);

        // 4.2 บันทึกราคาลงตาราง history_price (สำคัญมาก ไม่งั้นราคาไม่ขึ้น)
        $sql_price = "INSERT INTO history_price (Book_ID, Price, Status_date) 
                      VALUES ('$book_id', '$price', NOW())";
        mysqli_query($conn, $sql_price);

        echo "<script>
                alert('✅ เพิ่มสินค้าเรียบร้อยแล้ว');
                window.location='admin_product_list.php';
              </script>";
    } else {
        echo "Error: " . $sql_insert . "<br>" . mysqli_error($conn);
    }
} else {
    // ถ้าไม่ได้กดปุ่มเพิ่มมา ให้เด้งกลับหน้าฟอร์ม
    header('location: admin_add_book.php');
}
?>