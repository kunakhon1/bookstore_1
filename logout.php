<?php
session_start();
session_destroy(); // ล้างข้อมูล Session ทั้งหมด
header("location: index.php"); // เด้งกลับไปหน้าแรก
exit();
?>