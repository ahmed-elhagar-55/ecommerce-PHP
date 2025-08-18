<?php
include('inc/header.php');

$cart = $_SESSION['cart'] ?? [];
$total = 0;

// print_r($_SESSION);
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
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-12">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Product</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Total</th>
                            <th scope="col">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $index => $item):                         
                            $item_total = $item['price'] * $item['quantity'];
                            $total += $item_total;
                            $_SESSION['total']=$total;
                        ?>
                        <tr>
                            <th scope="row"><?=$index+1?></th>
                            <td><?=$item['name']?></td>
                            <td>EGP <?=$item['price']?></td>
                            <td>
                                <form action="admin/handler_adm/cart/create_cart_handler.php" method="POST">
                                    <input type="number" name="count" value="<?= $item['quantity']?>">
                                    <button type="submit" class="d-inline-flex btn btn-warning btn-sm ">change</button>
                                </form>
                            </td>
                            <td>EGP <?=$item_total?></td>
                            <td>
                                <form action="admin/handler_adm/cart/delete_cart_handler.php" method="POST">
                                    <input type="hidden" name="id" value="<?=$item['id']?>">
                                    <button type="submit" class="d-inline-flex btn btn-danger btn-sm ">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach;?>
                        <tr>
                            <td colspan="2">
                                Tatal Price
                            </td>
                            <td colspan="3">
                                <h3><?=$total?></h3>
                            </td>
                            <td>
                                <a href="checkout.php" class="btn btn-primary">Checkout</a>
                            </td>
                        </tr>
                </table>
            </div>
        </div>
    </div>
</section>
<?php include('inc/footer.php'); ?>