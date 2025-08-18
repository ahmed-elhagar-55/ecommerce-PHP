<?php
    // session_start();
    include("core_adm/function.php");
    include("core_adm/validation.php");
    include("includes/header.php");
    
  


?>


<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Products</h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Content Row -->
    <div class="row">

        <?php 
        showMessage();
        if(!isset($_GET['action'])){
            include("views_adm/products/all_pro.php");
        }elseif($_GET['action']=="create"){
            include("views_adm/products/create.php");
        }elseif($_GET['action']=="edit"){
            include("views_adm/products/edit.php");
        }
        ?>
    </div>



</div>
<!-- /.container-fluid -->


<?php include("includes/footer.php")?>