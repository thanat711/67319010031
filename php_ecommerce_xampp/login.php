<?php
session_start();
require 'inc/config.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if($user && password_verify($password, $user['password'])){
        unset($user['password']);
        $_SESSION['user'] = $user;
        header('Location: index.php');
        exit;
    } else {
        $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
    }
}
include 'inc/header.php';
?>
<div class="container mx-auto p-4">
  <h2 class="text-2xl mb-4">เข้าสู่ระบบ</h2>
  <?php if(!empty($error)): ?><div class="text-red-600 mb-2"><?= $error ?></div><?php endif; ?>
  <form method="post" class="max-w-md">
    <label class="block">ชื่อผู้ใช้ <input name="username" required class="border p-2 w-full"></label>
    <label class="block mt-2">รหัสผ่าน <input type="password" name="password" required class="border p-2 w-full"></label>
    <button class="mt-4 px-4 py-2 brand-color text-white rounded">เข้าสู่ระบบ</button>
  </form>
</div>
<?php include 'inc/footer.php'; ?>