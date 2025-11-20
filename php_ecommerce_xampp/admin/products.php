<?php
session_start();
require '../inc/config.php';
require '../inc/functions.php';
require_role('admin');
if(isset($_GET['approve'])){
    $id = intval($_GET['approve']);
    $pdo->prepare("UPDATE products SET is_approved = 1 WHERE id = ?")->execute([$id]);
}
$stm = $pdo->query("SELECT p.*, u.username as seller_name FROM products p LEFT JOIN users u ON p.seller_id = u.id ORDER BY created_at DESC");
$products = $stm->fetchAll();
include '../inc/header.php';
?>
<div class="container mx-auto p-4">
  <h2 class="text-2xl mb-4">จัดการสินค้า</h2>
  <table class="w-full border">
    <thead><tr><th>#</th><th>ชื่อ</th><th>ร้าน</th><th>สถานะ</th><th>การทำงาน</th></tr></thead>
    <tbody>
      <?php foreach($products as $p): ?>
      <tr>
        <td><?=$p['id']?></td>
        <td><?=htmlspecialchars($p['title'])?></td>
        <td><?=htmlspecialchars($p['seller_name'])?></td>
        <td><?= $p['is_approved'] ? 'อนุมัติ' : 'ยังไม่อนุมัติ' ?></td>
        <td><?php if(!$p['is_approved']): ?><a href="products.php?approve=<?=$p['id']?>" class="px-2 py-1 border">อนุมัติ</a><?php endif; ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include '../inc/footer.php'; ?>