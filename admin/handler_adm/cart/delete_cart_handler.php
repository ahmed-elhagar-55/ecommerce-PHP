<?php
session_start();

$id_pro = $_POST['id'] ?? null;
// echo $id_pro;
if ($id_pro && isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $index => $item) {
        if ($item['id'] == $id_pro) {
            unset($_SESSION['cart'][$index]);
            break;
        }
    }
}
header("location:../../../cart.php");
exit;