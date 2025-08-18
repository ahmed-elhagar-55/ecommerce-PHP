<?php
include('inc/header.php');
?>
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-8 mx-auto">
                <form action="handlers/register_handler.php" method="POST" class="form border my-2 p-3">
                    <div class="mb-3">
                        <?php 
                            showMessage();
                        ?>
                        <div class="mb-3">
                            <label for="">Username</label>
                            <input type="text" name="username" id="" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Email</label>
                            <input type="text" name="email" id="" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Password</label>
                            <input type="text" name="password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Confirm Password</label>
                            <input type="text" name="confirm_password" class="form-control">
                        </div>

                        <div class="mb-3">
                            <button class="btn btn-success" type="submit"> Send </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php include('inc/footer.php'); ?>