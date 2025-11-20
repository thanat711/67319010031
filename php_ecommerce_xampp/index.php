<?php
session_start();
require 'inc/config.php';
require 'inc/functions.php';
include 'inc/header.php';

// Fetch approved products
$stmt = $pdo->prepare("SELECT p.*, s.name as seller_name FROM products p LEFT JOIN sellers s ON p.seller_id = s.id WHERE p.is_approved = 1 ORDER BY p.created_at DESC");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container mx-auto p-4">
  <h1 class="text-3xl font-semibold mb-4">ร้านค้าออนไลน์</h1>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
    <?php foreach($products as $p): ?>
    <div class="border rounded p-4 shadow-sm">
      <img src="<?= htmlspecialchars($p['image'] ?: 'assets/img/placeholder.png') ?>" alt="" class="w-full h-48 object-cover mb-2">
      <h2 class="text-xl font-medium"><?= htmlspecialchars($p['title']) ?></h2>
      <p class="text-sm">โดย <?= htmlspecialchars($p['seller_name'] ?? 'ร้านค้า') ?></p>
      <p class="font-bold mt-2"><?= number_format($p['price'],2) ?> ฿</p>
      <div class="mt-3 flex gap-2">
        <button class="quick-view px-3 py-1 rounded bg-rose-700 text-white" data-id="<?= $p['id'] ?>">ดูด่วน</button>
        <form method="post" action="add_to_cart.php" class="inline">
          <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
          <button class="px-3 py-1 rounded border">เพิ่มเข้าตะกร้า</button>
        </form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include 'inc/footer.php'; ?>
