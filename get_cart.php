<?php
session_start();

$cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;

foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}

echo json_encode([
    'items' => $cartItems,
    'total' => $total
]);
?>