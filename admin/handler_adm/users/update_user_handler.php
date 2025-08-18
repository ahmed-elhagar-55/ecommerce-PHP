<?php 

include("../../core_adm/validation.php");
include("../../core_adm/function.php");



if($_SERVER['REQUEST_METHOD']=="POST"){
    
        
    $id_user=$_POST['id'];
    $username=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $confirm_password=$_POST['confirm_password'];
    $premission=$_POST['premission'];

    if(!empty($password) ){
        $error= validateAuthorization($username,$email,$password,$confirm_password,$premission);
            
            if(!empty($error)){
                setMessage("danger",$error);
                header("location:../../users.php?action=edit");
                exit;
            }
            if(updateUser($id_user,$username,$email,$password,$premission)){
                setMessage("success","User Updated Successfully");
                header("location:../../users.php");
                exit;
            }
                
    }else{
        if(updateUserNoPassword($id_user,$username,$email,$premission)){
            setMessage("success","User Updated Successfully");
            header("location:../../users.php");
            exit;
        }
    }
        
    
    

}























?>