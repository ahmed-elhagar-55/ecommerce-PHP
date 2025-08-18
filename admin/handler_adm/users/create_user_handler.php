<?php 

include("../../core_adm/function.php");
include("../../core_adm/validation.php");

if($_SERVER['REQUEST_METHOD']=="POST"){

    $username=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $confirm_password=$_POST['confirm_password'];
    $premission=$_POST['premission'];

    
    $error= validateAuthorization($username,$email,$password,$confirm_password,$premission);
    
    if(!empty($error)){
        setMessage("danger",$error);
        header("location:../../users.php?action=create");
        exit;
    }
    

    if(createUser($username,$email,$password,$premission)){
        setMessage("success","User Created Successfully");
        header("location:../../users.php");
        exit;
    }


}

























?>