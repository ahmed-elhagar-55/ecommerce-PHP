<?php 
include("../../core_adm/function.php");
include("../../core_adm/validation.php");


if($_SERVER['REQUEST_METHOD']=="POST" && isset($_FILES['image'])){

    $name=$_POST['name'];
    $price=$_POST['price'];
    $category=$_POST['category'];
    $brand=$_POST['brand'];
    $description=$_POST['description'];
    $count=$_POST['count'];
    $image=$_FILES['image'];
    
    
    $error=productValidation($name,$price,$category,$brand,$description,$count,$image);
    
    if(!empty($error)){
        setMessage("danger",$error);
        header("location:../../products.php?action=create");
        exit;
    }
    $image=$_SESSION['image_new_name'];
    if(createProduct($name,$price,$category,$brand,$description,$count,$image)){
        setMessage("success","Product Created Successfully");
        header("location:../../products.php");
        exit;
    }
    
    


}























?>