<?php include('inc/header.php'); ?>
<?php
    if (!$_SESSION['user']) {
    setMessage("danger", "you can't access in cart ,please registe in site");
    header("location:index.php");
    exit;
    }
?>
<!-- Header-->
<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Shop in style</h1>
            <p class="lead fw-normal text-white-50 mb-0">With this shop hompeage template</p>
        </div>
    </div>
</header>
<!-- Section-->
<?php

// print_r($_SESSION);

?>
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-4">
                <div class="border p-2">
                    <div class="products">
                        <ul class="list-unstyled">
                            <?php foreach ($_SESSION['cart'] as $pro):?>
                            <li class="border p-2 my-1">
                                <?=$pro['name'] ?>-
                                <span class="text-success mx-2 mr-auto bold"><?=$pro['quantity'] ?> x
                                    <?=$pro['price'] ?></span>
                            </li>
                            <?php endforeach;?>
                        </ul>
                    </div>
                    <h3>Total :EGP <?=$_SESSION['total']?></h3>
                </div>
            </div>
            <div class="col-8">

                <form action="admin/handler_adm/cart/create_order_handler.php" method="POST"
                    class="form border my-2 p-3">

                    <div class="mb-3">
                        <div class="mb-3">
                            <label for="">Name</label>
                            <input type="text" readonly name="name" value="<?=$_SESSION['user']['name']?>"
                                class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Email</label>
                            <input type="email" readonly name="email" value="<?=$_SESSION['user']['email']?>"
                                class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Address</label>
                            <input type="text" name="address" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Phone</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Notes</label>
                            <input type="text" name="notes" value="" class="form-control">
                        </div>
                        <div class="mb-3">
                            <input type="submit" value="Send" class="btn btn-success">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php include('inc/footer.php'); ?>