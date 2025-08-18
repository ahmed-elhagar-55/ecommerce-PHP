<?php

include("../../core_adm/validation.php");
include("../../core_adm/function.php");


if ($_SERVER['REQUEST_METHOD'] !== "POST" || !isset($_POST['id'])) {
    setMessage("danger", "invalid request");
    header("location:../../users.php");
    exit;
}
    $id = $_POST['id'];

    if (deleteUser($id)) {
        setMessage("success", "User Deleted Successfully");
        header("location:../../users.php");
        exit;
    }else{
        setMessage("danger", "fail Deleted user");
        header("location:../../users.php");
        exit;
    }