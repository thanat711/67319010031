<?php
session_start();
require 'inc/config.php';
if(!isset($_SESSION['user'])){
    header('Location: login.php');
    exit;
}
$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){
    header('Location: cart.php');
    exit;
}
$total = 0;
foreach($cart as $c) $total += $c['price']*$c['qty'];
// create order
$pdo->beginTransaction();
$stmt = $pdo->prepare("INSERT INTO orders (user_id, total, created_at) VALUES (?,?,NOW())");
$stmt->execute([$_SESSION['user']['id'],$total]);
$order_id = $pdo->lastInsertId();
$stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, title, price, qty) VALUES (?,?,?,?,?)");
foreach($cart as $c){
    $stmt->execute([$order_id,$c['id'],$c['title'],$c['price'],$c['qty']]);
}
$pdo->commit();
unset($_SESSION['cart']);
header('Location: order_history.php');
