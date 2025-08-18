<?php

include('../admin/core_adm/function.php');
include('../core_side/validation.php');



if($_SERVER['REQUEST_METHOD']==="POST"){
    $username=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $confirm_password=$_POST['confirm_password'];
    
    $error= validateRegister($username,$email,$password,$confirm_password);
    
    if(!empty($error)){
        setMessage("danger",$error);
        header("location:../register.php");
        exit;
    }
    
    if(createUser($username,$email,$password,$premission)){
        setMessage("success","User Register Successfully");
        header("location:../index.php");
        exit;
    }
    
}


?>