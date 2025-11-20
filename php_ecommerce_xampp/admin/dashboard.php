<?php
session_start();
require '../inc/config.php';
require '../inc/functions.php';
require_role('admin');
include '../inc/header.php';
?>
<div class="container mx-auto p-4">
  <h2 class="text-2xl">Admin Dashboard</h2>
  <ul>
    <li><a class="brand-text" href="users.php">จัดการผู้ใช้</a></li>
    <li><a class="brand-text" href="products.php">จัดการสินค้า</a></li>
    <li><a class="brand-text" href="orders.php">จัดการคำสั่งซื้อ</a></li>
  </ul>
</div>
<?php include '../inc/footer.php'; ?>