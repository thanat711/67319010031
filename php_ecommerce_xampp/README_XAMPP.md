# PHP E-commerce (XAMPP) - Quick Install Guide

## สิ่งที่มีในโปรเจค
- PHP + MySQL project พร้อมใช้งานใน XAMPP
- โครงสร้างโฟลเดอร์: inc/, seller/, admin/, assets/, sql/
- Tailwind CSS (CDN) และ Google Font (Kanit)
- ฟีเจอร์: ลงทะเบียน/ล็อกอิน, ตะกร้า, สั่งซื้อ, Seller & Admin dashboard, การอนุมัติสินค้าโดย Admin
- ไฟล์ SQL สำหรับสร้างฐานข้อมูล: `sql/schema.sql`

## วิธีติดตั้งใน XAMPP (Windows)
1. ติดตั้ง XAMPP แล้วเปิด Apache และ MySQL
2. คัดลอกโฟลเดอร์ `php_ecommerce_xampp` ไปไว้ที่ `C:\xampp\htdocs\`
3. เปิด phpMyAdmin (http://localhost/phpmyadmin) แล้วรันไฟล์ `sql/schema.sql` (หรือใช้ MySQL CLI):
   - ก่อนรัน ให้แก้ไขค่า `INSERT INTO users` เพื่อใส่ `password_hash` จริง
   - หรือรัน SQL แล้วเปลี่ยนรหัสผ่านของผู้ใช้ด้วย PHP script
4. แก้ไฟล์ `inc/config.php` ถ้าจำเป็น (username/password ของ DB)
5. เข้าเว็บ: http://localhost/php_ecommerce_xampp/index.php

## หมายเหตุ
- ตัวอย่างนี้ใช้ session-based cart และเป็นต้นแบบสำหรับการพัฒนาเพิ่มเติม
- ใส่รูปสินค้าไปใน `assets/img/` และเก็บ path ในฟิลด์ `image` ของตาราง products
- ปรับปรุงความปลอดภัย (CSRF, input validation, file upload) ก่อนใช้งานจริง

## คำสั่งสร้าง password_hash (ตัวอย่าง)
ใช้ PHP CLI สร้าง hash:
```php
<?php
echo password_hash('admin123', PASSWORD_DEFAULT);
```
คัดลอกค่าแล้วแทนที่ใน `sql/schema.sql` สำหรับ admin user ตัวอย่าง
