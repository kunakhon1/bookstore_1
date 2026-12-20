# BookStation - ร้านหนังสือออนไลน์

## 🌐 Live Demo
- **หน้าร้านค้า:** https://bookstation.infinityfreeapp.com/

เว็บแอปพลิเคชันร้านหนังสือออนไลน์ พัฒนาด้วย **PHP**, **MySQL**, **Tailwind CSS** และ **PHPMailer**

## ฟีเจอร์หลัก

### ฝั่งลูกค้า (Customer)
- แสดงรายการหนังสือมาใหม่, กรองตามหมวดหมู่ และค้นหาหนังสือ
- ระบบตะกร้าสินค้า, สั่งซื้อสินค้า (Checkout) และตัดสต็อกอัตโนมัติ
- ดูประวัติและรายละเอียดคำสั่งซื้อ
- สมัครสมาชิก, เข้าสู่ระบบ, แก้ไขข้อมูลส่วนตัว/ที่อยู่ และเปลี่ยนรหัสผ่าน
- ระบบลืมรหัสผ่านพร้อมส่งรหัส OTP ทางอีเมล

### ฝั่งผู้ดูแลระบบ (Admin)
- เข้าสู่ระบบจัดการหลังบ้าน (`admin_login.php`)
- เพิ่ม / แก้ไข / ลบ และเปิด-ปิดการเผยแพร่หนังสือ
- ดูรายการและจัดการสถานะคำสั่งซื้อ (พร้อมระบบคืนสต็อกเมื่อยกเลิกออเดอร์)

## วิธีติดตั้งและรันโปรเจกต์

1. คัดลอกโฟลเดอร์โปรเจกต์ไปไว้ใน Web Server เช่น:
   - **Laragon:** `C:\laragon\www\db_bookstore_1`
   - **XAMPP:** `C:\xampp\htdocs\db_bookstore_1`
2. เปิด Apache และ MySQL
3. สร้างฐานข้อมูลชื่อ `db_bookstore` และนำเข้าโครงสร้างตาราง (Import SQL)
4. ตรวจสอบค่าการเชื่อมต่อฐานข้อมูลในไฟล์ `connect.php`:
   ```php
   $servername = 'localhost';
   $username   = 'root';
   $password   = '';
   $dbname     = 'db_bookstore';
   ```
5. *(ตัวเลือก)* หากต้องการใช้งานระบบส่ง OTP ลืมรหัสผ่าน ให้ตั้งค่า Gmail และ App Password ในไฟล์:
   - `forgot_password_db.php`
   - `resend_otp.php`
6. เปิดเบราว์เซอร์เข้าใช้งานที่:
   - หน้าร้านค้า: `http://localhost/db_bookstore_1/`
   - หน้า Admin: `http://localhost/db_bookstore_1/admin_login.php`
