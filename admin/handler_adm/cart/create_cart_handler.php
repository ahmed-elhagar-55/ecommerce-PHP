<?php

include("../../core_adm/function.php");
include("../../core_adm/validation.php");

if (isset($_POST['pro_id'])) {
    $product_id = $_POST['pro_id'] ?? null;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $products = getProduct();

    if ($product_id) {
        foreach ($products as $product) {
            if ($product['id'] == $product_id) {
                $found = false;

                foreach ($_SESSION['cart'] as &$item) {
                    if ($item['id'] == $product_id) {
                        $item['quantity']+= 1;
                        $found = true;
                        break;
                    } 
                }
                if (!$found) {
                    $_SESSION['cart'][] = [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'quantity' => 1
                    ];
                }
            }
        }

        header("location:../../../cart.php");
        exit;
    }
}