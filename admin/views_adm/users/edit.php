<?php
    $id_user= isset($_GET['id']) ? $_GET['id'] : 0;
    $user=getUserById($id_user);

    if(!$user){
        setMessage("danger","Not Found user");
        header("location:../../users.php");
        exit;
    }
?>

<!-- ....................... -->
<section class="py-5" style="width:100%;">
    <div class="container px-4 px-lg-5 mt-2">
        <div class="row">
            <div class="col-12 mx-auto">
                <form action="handler_adm/users/update_user_handler.php" method="POST" class="form border my-2 p-3">
                    <div class="mb-3">
                        <input type="hidden" name="id" value="<?=$id_user?>">

                        <div class="mb-3">
                            <label for="">Username</label>
                            <input type="text" name="username" value="<?=$user['username']?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Email</label>
                            <input type="text" name="email" value="<?=$user['email']?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Password</label>
                            <input type="text" name="password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Confirm Password</label>
                            <input type="text" name="confirm_password" class="form-control">
                        </div>
                        <div class=" mb-3">
                            <label for="">Premission </label>
                            <select class="form-control" name="premission" aria-label="Default select example">
                                <option value="owner" <?=$user['premission']=="owner" ?"selected":"" ?>>Owner</option>
                                <option value="admin" <?=$user['premission']=="admin" ?"selected":"" ?>>Admin</option>
                                <option value="user" <?=$user['premission']=="user" ?"selected":"" ?>>User</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <button class="btn btn-success" type="submit"> Edit User</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>