<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>price</th>
            <th>Image</th>
            <th>Category</th>
            <th>Brand</th>
            <th>Description</th>
            <th>Count</th>
            <th>Controls</th>

        </tr>
    </thead>
    <tbody>
        <?php 
            $products=getProduct();
            foreach($products as $product):
        ?>
        <tr>
            <td><?=$product['id']?></td>
            <td><?=$product['name']?></td>
            <td><?=$product['price']?></td>
            <td><img src="images/<?=$product['image']?>" style="width:150px;height:150px"></td>
            <td><?=$product['category']?></td>
            <td><?=$product['brand']?></td>
            <td><?=$product['description']?></td>
            <td><?=$product['count']?></td>
            <td class="d-flex ">
                <a href="?action=edit&id=<?=$product['id']?>" class="btn btn-warning btn-sm m-1 ">Edit</a>
                <form action="handler_adm/products/delete_pro.php" method="POST">
                    <input type="hidden" name="id" value="<?=$product['id']?>">
                    <button class="btn btn-danger btn-sm m-1">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach ;?>
    </tbody>
</table>
<a href=" ?action=create" class="btn btn-success">Add New product</a>