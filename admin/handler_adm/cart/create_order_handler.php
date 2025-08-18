<?php


include("../../core_adm/function.php");
include("../../core_adm/validation.php");

if (isset($_SESSION['cart'])) {

    $order_list = $_SESSION['cart'];
    // echo "<pre>";
    // print_r($order_list);
    // exit;


    $id_user = $_SESSION['user']['id'];

    $name_user = $_SESSION['user']['name'];

    $email_user = $_SESSION['user']['email'];

    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $notes = $_POST['notes'];

    if ($error = orderValidation($address, $phone)) {
        setMessage("danger","you send data ");
        header("location:../../../index.php");
        exit;
    }

     if (createOrder($order_list ,$id_user, $name_user, $email_user, $address, $phone, $notes)) {
        setMessage("success", "Order Created Successfully");
        header("location:../../../index.php");
        exit;
    }
    // }
}