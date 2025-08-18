<?php
    $id_pro= isset($_GET['id'])?$_GET['id']:0;
    $product=getProductById($id_pro);
      
    if(!$product){
        setMessage("danger","Not Found Product");
        header("location:../../products.php");
        exit;
    }
?>

<section class="py-3" style="width:100%;">
    <div class="container ">
        <div class="row">
            <div class="col-12">
                <form action="handler_adm/products/update_pro_handler.php" method="POST" class="form border my-2 p-3"
                    enctype="multipart/form-data">
                    <div class="mb-3">
                        <?php //showMessage();?>
                        <h3>Update Product</h3>
                        <input type="hidden" name="id" value="<?=$id_pro?>">
                        <div class="mb-3">
                            <label for="">Product Name:</label>
                            <input type="text" name="name" class="form-control" value="<?=$product['name'];?>">
                        </div>
                        <div class="mb-3">
                            <label for="">Product Price:</label>
                            <input type="number" name="price" class="form-control" value="<?=$product['price'];?>">
                        </div>
                        <div class="mb-3">
                            <label for="">Choose Category:</label>
                            <select name="category" class="form-control" aria-label="Default select example">
                                <option value="phone" <?=$product['category']=="phone" ?"selected":"" ?>>Phone
                                </option>
                                <option value="labtop" <?=$product['category']=="labtop" ?"selected":"" ?>>Labtop
                                </option>
                                <option value="clothes" <?=$product['category']=="clothes" ?"selected":"" ?>>Clothes
                                </option>
                                <option value="tablet" <?=$product['category']=="tablet" ?"selected":"" ?>>tablet
                                </option>
                                <option value="wristwatches" <?=$product['category']=="wristwatches" ?"selected":"" ?>>
                                    Wristwatches</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="">Choose Brand:</label>
                            <select name="brand" class="form-control" aria-label="Default select example">
                                <option value="oppo" <?=$product['brand']=="oppo" ?"selected":"" ?>>Oppo</option>
                                <option value="mac" <?=$product['brand']=="mac" ?"selected":"" ?>>Mac</option>
                                <option value="townteam" <?=$product['brand']=="townteam" ?"selected":"" ?>>Townteam
                                </option>
                                <option value="rolex" <?=$product['brand']=="rolex" ?"selected":"" ?>>Rolex</option>
                                <option value="rolex" <?=$product['brand']=="rolex" ?"selected":"" ?>>Apple</option>
                                <option value="dell" <?=$product['brand']=="dell" ?"selected":"" ?>>Dell</option>
                                <option value="sumsung" <?=$product['brand']=="sumsung" ?"selected":"" ?>>Sumsung
                                </option>


                            </select>
                        </div>
                        <div class="form-floating mb-3">
                            <label for="exampleInputEmail1" class="form-label">Description Product:</label>
                            <textarea class="form-control" name="description"
                                id="floatingTextarea"><?=$product['description'];?> </textarea>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Count Product:</label>
                            <input type="text" name="count" value="<?=$product['count'];?>" class="form-control"
                                id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>

                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Image Product:</label>
                            <input type="file" name="image" id="exampleInputEmail1" aria-describedby="emailHelp">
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