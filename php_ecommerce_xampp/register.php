<?php
session_start();
require 'inc/config.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'] ?? 'user';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role, created_at) VALUES (?,?,?,NOW())");
    $stmt->execute([$username, $hash, $role]);
    header('Location: login.php');
    exit;
}
include 'inc/header.php';
?>
<div class="container mx-auto p-4">
  <h2 class="text-2xl mb-4">สมัครสมาชิก</h2>
  <form method="post" class="max-w-md">
    <label class="block">ชื่อผู้ใช้ <input name="username" required class="border p-2 w-full"></label>
    <label class="block mt-2">รหัสผ่าน <input type="password" name="password" required class="border p-2 w-full"></label>
    <label class="block mt-2">ประเภทผู้ใช้
      <select name="role" class="border p-2 w-full">
        <option value="user">ผู้ใช้ทั่วไป</option>
        <option value="seller">ผู้ขาย</option>
      </select>
    </label>
    <button class="mt-4 px-4 py-2 brand-color text-white rounded">สมัคร</button>
  </form>
</div>
<?php include 'inc/footer.php'; ?>