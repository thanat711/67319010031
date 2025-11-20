<?php
// Header included on every page
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ร้านค้าออนไลน์</title>
<link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<style>
  body { font-family: 'Kanit', sans-serif; }
  .brand-color { background-color: #800000; } /* maroon */
  .brand-text { color: #800000; }
</style>
</head>
<body class="bg-gray-50">
<header class="brand-color text-white p-4">
  <div class="container mx-auto flex justify-between items-center">
    <a href="index.php" class="text-xl font-bold">ร้านค้าออนไลน์</a>
    <nav class="flex items-center gap-3">
      <a href="index.php">หน้าแรก</a>
      <?php if(is_logged_in()): ?>
        <?php $u = current_user(); ?>
        <span>สวัสดี, <?= htmlspecialchars($u['username']) ?></span>
        <?php if($u['role'] === 'seller'): ?>
          <a href="seller/dashboard.php">Seller</a>
        <?php endif; ?>
        <?php if($u['role'] === 'admin'): ?>
          <a href="admin/dashboard.php">Admin</a>
        <?php endif; ?>
        <a href="cart.php">ตะกร้า</a>
        <a href="logout.php">ออกจากระบบ</a>
      <?php else: ?>
        <a href="register.php">สมัครสมาชิก</a>
        <a href="login.php">เข้าสู่ระบบ</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
