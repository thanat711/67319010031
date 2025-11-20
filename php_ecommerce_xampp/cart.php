<?php
session_start();
require 'inc/config.php';
include 'inc/header.php';
$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach($cart as $item) $total += $item['price']*$item['qty'];
?>
<div class="container mx-auto p-4">
  <h2 class="text-2xl mb-4">ตะกร้าสินค้า</h2>
  <?php if(empty($cart)): ?>
    <p>ไม่มีสินค้าในตะกร้า</p>
  <?php else: ?>
  <table class="w-full border">
    <thead><tr><th>สินค้า</th><th>ราคา</th><th>จำนวน</th><th>รวม</th></tr></thead>
    <tbody>
    <?php foreach($cart as $c): ?>
      <tr><td><?=htmlspecialchars($c['title'])?></td><td><?=number_format($c['price'],2)?></td><td><?=intval($c['qty'])?></td><td><?=number_format($c['price']*$c['qty'],2)?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <p class="mt-4 font-bold">รวมทั้งหมด <?= number_format($total,2) ?> ฿</p>
  <form method="post" action="checkout.php"><button class="mt-2 px-4 py-2 brand-color text-white rounded">ชำระเงิน</button></form>
  <?php endif; ?>
</div>
<?php include 'inc/footer.php'; ?>