<?php
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>
<?php
require_once 'header.php';
require_once 'carousel.php';
require_once 'category.php';

require_once 'products.php';
require_once 'footer.php';
?>
