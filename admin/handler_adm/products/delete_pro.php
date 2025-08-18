<?php

include("../../core_adm/validation.php");
include("../../core_adm/function.php");


if ($_SERVER['REQUEST_METHOD'] !== "POST" || !isset($_POST['id'])) {
    setMessage("danger", "invalid request");
    header("location:../../products.php?action=create");
    exit;
}



    $id = $_POST['id'];

    if (deleteProduct($id)) {
        setMessage("success", "Product Deleted Successfully");
        header("location:../../products.php");
        exit;
    }else{
        setMessage("danger", "fail Deleted Product");
        header("location:../../products.php");
        exit;
    }