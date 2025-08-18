<?php


include("../../core_adm/function.php");
include("../../core_adm/validation.php");


if($_SERVER['REQUEST_METHOD']=="POST"){
    $email=$_POST['email'];
    $password=trim($_POST['password']);
    
    $error=loginValidation($email,$password);
    
    if(!empty($error)){
        setMessage("danger",$error);
        header("location:../../index.php");
        exit;
    }

    if(loginUser($email,$password)){
        setMessage("success","User Login Successfully");
        header("location:../../dashboard.php");
        exit;
    }else{
        setMessage("danger","can't access in this page");
        header("location:../../index.php");
        exit;
    }
    
    
}






















?>