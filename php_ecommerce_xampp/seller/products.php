<?php
session_start();
require '../inc/config.php';
require '../inc/functions.php';
require_role('seller');
$u = current_user();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $title = $_POST['title']; $price = $_POST['price']; $desc = $_POST['description'];
    $stmt = $pdo->prepare("INSERT INTO products (seller_id,title,description,price,is_approved,created_at) VALUES (?,?,?,?,0,NOW())");
    $stmt->execute([$u['id'],$title,$desc,$price]);
    $msg = 'เพิ่มสินค้าเรียบร้อย รอการอนุมัติจาก Admin';
}
$stm = $pdo->prepare("SELECT * FROM products WHERE seller_id = ? ORDER BY created_at DESC");
$stm->execute([$u['id']]);
$products = $stm->fetchAll();
include '../inc/header.php';
?>
<div class="container mx-auto p-4">
  <h2 class="text-2xl mb-4">จัดการสินค้า</h2>
  <?php if(!empty($msg)):?><div class="text-green-600"><?=$msg?></div><?php endif; ?>
  <form method="post" class="mb-4 max-w-lg">
    <input name="title" placeholder="ชื่อสินค้า" class="border p-2 w-full mb-2" required>
    <input name="price" placeholder="ราคา" class="border p-2 w-full mb-2" required type="number" step="0.01">
    <textarea name="description" placeholder="คำอธิบาย" class="border p-2 w-full mb-2"></textarea>
    <button class="px-3 py-2 brand-color text-white rounded">เพิ่ม</button>
  </form>

  <h3 class="text-xl">สินค้าของคุณ</h3>
  <ul>
    <?php foreach($products as $p): ?>
      <li><?=htmlspecialchars($p['title'])?> - <?= $p['is_approved'] ? 'อนุมัติแล้ว' : 'รออนุมัติ' ?></li>
    <?php endforeach; ?>
  </ul>
</div>
<?php include '../inc/footer.php'; ?>