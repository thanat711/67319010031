<?php
require 'inc/config.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT p.*, s.name as seller_name FROM products p LEFT JOIN sellers s ON p.seller_id = s.id WHERE p.id = ? LIMIT 1");
$stmt->execute([$id]);
$p = $stmt->fetch();
if(!$p){ echo '<div class="modal fixed inset-0 flex items-center justify-center"><div class="bg-white p-4">ไม่พบสินค้า <button class="modal-close">ปิด</button></div></div>'; exit; }
?>
<div class="modal fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 p-4">
  <div class="bg-white p-4 rounded w-full max-w-2xl">
    <div class="flex gap-4">
      <img src="<?= htmlspecialchars($p['image'] ?: 'assets/img/placeholder.png') ?>" class="w-1/3 object-cover">
      <div class="flex-1">
        <h3 class="text-2xl"><?= htmlspecialchars($p['title']) ?></h3>
        <p class="text-sm">โดย <?= htmlspecialchars($p['seller_name'] ?? '') ?></p>
        <p class="mt-2"><?= nl2br(htmlspecialchars($p['description'])) ?></p>
        <p class="font-bold mt-2"><?= number_format($p['price'],2) ?> ฿</p>
        <div class="mt-3 flex gap-2">
          <form method="post" action="add_to_cart.php"><input type="hidden" name="product_id" value="<?=$p['id']?>"><button class="px-3 py-1 rounded border">เพิ่มเข้าตะกร้า</button></form>
          <button class="modal-close px-3 py-1 rounded border">ปิด</button>
        </div>
      </div>
    </div>
  </div>
</div>
