<?php 

include("../../core_adm/validation.php");
include("../../core_adm/function.php");



if($_SERVER['REQUEST_METHOD']=="POST" && isset($_FILES['image'])){
    
        
    $id_pro=$_POST['id'];
    $name=$_POST['name'];
    $price=$_POST['price'];
    $category=$_POST['category'];
    $brand=$_POST['brand'];
    $description=$_POST['description'];
    $count=$_POST['count'];
    $image=$_FILES['image'];
    
    if($_FILES['image']['error']==0){
    $error=productValidation($name,$price,$category,$brand,$description,$count,$image);
    
    if(!empty($error)){
        setMessage("danger",$error);
        header("location:../../products.php?action=create");
        exit;
    }
    $image=$_SESSION['image_new_name'];
    if(updateProduct($id_pro,$name,$price,$category,$brand,$description,$count,$image)){
        setMessage("success","Product Updated Successfully");
        header("location:../../products.php");
        exit;
    }
}else{
        if(updateProductNoImage($id_pro,$name,$price,$category,$brand,$description,$count)){
            setMessage("success","Product Updated Successfully");
            header("location:../../products.php");
            exit;
        }
    }    
    


}























?>