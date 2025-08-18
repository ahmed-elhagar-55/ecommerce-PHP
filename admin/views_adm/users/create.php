<section class="py-5" style="width:100%;">
    <div class="container px-4 px-lg-5 mt-2">
        <div class="row">
            <div class="col-12 mx-auto">
                <form action="handler_adm/users/create_user_handler.php" method="POST" class="form border my-2 p-3">
                    <div class="mb-3">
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
                            <label for="">Premission </label>
                            <select class="form-select" name="premission" aria-label="Default select example">
                                <option value="owner">Owner</option>
                                <option value="admin">Admin</option>
                                <option value="user">User</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <button class="btn btn-success" type="submit"> Add User</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>