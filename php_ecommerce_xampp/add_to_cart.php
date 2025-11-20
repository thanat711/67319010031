<?php
session_start();
require 'inc/config.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $pid = intval($_POST['product_id']);
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? LIMIT 1");
    $stmt->execute([$pid]);
    $p = $stmt->fetch();
    if(!$p){ header('Location: index.php'); exit; }
    // use session cart
    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    $_SESSION['cart'][$pid] = [
        'id'=>$p['id'],'title'=>$p['title'],'price'=>$p['price'],'qty'=>($_SESSION['cart'][$pid]['qty'] ?? 0)+1
    ];
}
header('Location: cart.php');
