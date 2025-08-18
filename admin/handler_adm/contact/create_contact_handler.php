<?php 

include("../../core_adm/function.php");
include("../../core_adm/validation.php");

if($_SERVER['REQUEST_METHOD']=="POST"){

    $username=$_POST['name'];
    $email=$_POST['email'];
    $message=$_POST['message'];
     
    // print_r($_POST);
    // exit;

    
    $error= validateContact($username,$email,$message);
    
    if(!empty($error)){
        setMessage("danger",$error);
        header("location:../../../contact.php");
        exit;
    }
    

    if(createContact($username,$email,$message)){
        setMessage("success"," Contact Successfully");
        header("location:../../../contact.php");
        exit;
    }


}

























?>