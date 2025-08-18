<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Password</th>
            <th>Premission</th>
            <th>Controls</th>
        </tr>
    </thead>
    <tbody>
        <?php 

            $users=getuser();
            foreach($users as $user):
        ?>
        <tr>
            <td><?=$user['id']?></td>
            <td><?=$user['username']?></td>
            <td><?=$user['email']?></td>
            <td><?=$user['password']?></td>
            <td><?=$user['premission']?></td>
            <td class="d-flex ">
                <?php if(isset($_SESSION['user']) && $_SESSION['user']['premission']=="owner"):?>
                <a href="?action=edit&id=<?=$user['id']?>" class="btn btn-warning btn-sm m-1 ">Edit</a>
                <form action="handler_adm/users/delete_user.php" method="POST">
                    <input type="hidden" name="id" value="<?=$user['id']?>">
                    <button class="btn btn-danger btn-sm m-1">Delete</button>
                </form>
                <?php endif ;?>
            </td>
        </tr>
        <?php endforeach ;?>
    </tbody>
</table>
<a href=" ?action=create" class="btn btn-success">Add New User</a>