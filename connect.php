<?php

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'db_bookstore';

$conn = mysqli_connect($servername, $username, $password, $dbname);

mysqli_set_charset($conn, "utf8");

// 1. ตั้งค่าภาษาให้เป็น UTF-8 (กันภาษาต่างดาว)
mysqli_set_charset($conn, "utf8");

// 2. ตั้งเวลาของ PHP ให้เป็นประเทศไทย
date_default_timezone_set('Asia/Bangkok');

// 3. ตั้งเวลาของ Database (MySQL) ให้เป็น +7 (ประเทศไทย)
// เพื่อให้คำสั่ง SQL เช่น NOW() ได้เวลาที่ถูกต้อง
mysqli_query($conn, "SET time_zone = '+07:00'");

/*if (!$conn) {
    	die("Connection : failed (เชื่อมต่อฐานข้อมูล ไม่ สำเร็จ)" . mysqli_connect_error());
	} else {
		echo "Connection : OK (เชื่อมต่อฐานข้อมูลสำเร็จ)";
	}
*/

?>