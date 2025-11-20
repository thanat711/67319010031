<?php
session_start();
require 'inc/config.php';
if(!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
include 'inc/header.php';
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user']['id']]);
$orders = $stmt->fetchAll();
?>
<div class="container mx-auto p-4">
  <h2 class="text-2xl mb-4">ประวัติคำสั่งซื้อ</h2>
  <?php if(!$orders): ?><p>ยังไม่มีคำสั่งซื้อ</p><?php else: ?>
    <?php foreach($orders as $o): ?>
      <div class="border p-3 mb-3">
        <div>Order #<?=$o['id']?> - <?= $o['created_at'] ?> - <?= number_format($o['total'],2) ?> ฿</div>
        <div class="mt-2">
          <?php $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?"); $stmt->execute([$o['id']]); $items = $stmt->fetchAll(); ?>
          <ul>
            <?php foreach($items as $it): ?><li><?=htmlspecialchars($it['title'])?> x <?= $it['qty'] ?> (<?= number_format($it['price'],2) ?>)</li><?php endforeach; ?>
          </ul>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
<?php include 'inc/footer.php'; ?>