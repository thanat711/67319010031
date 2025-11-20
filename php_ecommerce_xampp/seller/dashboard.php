<?php
session_start();
require '../inc/config.php';
require '../inc/functions.php';
require_role('seller');
include '../inc/header.php';
?>
<div class="container mx-auto p-4">
  <h2 class="text-2xl">Seller Dashboard</h2>
  <ul>
    <li><a class="brand-text" href="products.php">จัดการสินค้า</a></li>
    <li><a class="brand-text" href="orders.php">คำสั่งซื้อของฉัน</a></li>
  </ul>
</div>
<?php include '../inc/footer.php'; ?>