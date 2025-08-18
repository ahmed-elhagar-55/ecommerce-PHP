<section class="py-3" style="width:100%;">
    <div class="container ">
        <div class="row">
            <div class="col-12">
                <form action="handler_adm/products/create_pro_handler.php" method="POST" class="form border my-2 p-3"
                    enctype="multipart/form-data">
                    <div class="mb-3">
                        <?php //showMessage();?>
                        <h3>Create Product</h3>
                        <div class="mb-3">
                            <label for="">Product Name:</label>
                            <input type="text" name="name" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Product Price:</label>
                            <input type="number" name="price" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Choose Category:</label>
                            <select name="category" class="form-control" aria-label="Default select example">
                                <option value="phone">Phone</option>
                                <option value="labtop">Labtop</option>
                                <option value="clothes">Clothes</option>
                                <option value="tablet">tablet</option>
                                <option value="wristwatches">Wristwatches</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="">Choose Brand:</label>
                            <select name="brand" class="form-control" aria-label="Default select example">
                                <option value="oppo">Oppo</option>
                                <option value="mac">Mac</option>
                                <option value="townteam">Townteam</option>
                                <option value="rolex">Rolex</option>
                                <option value="rolex">Apple</option>
                                <option value="dell">Dell</option>
                                <option value="sumsung">Sumsung</option>


                            </select>
                        </div>
                        <div class="form-floating mb-3">
                            <label for="exampleInputEmail1" class="form-label">Description Product:</label>
                            <textarea class="form-control" name="description" id="floatingTextarea"> </textarea>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Count Product:</label>
                            <input type="text" name="count" class="form-control" id="exampleInputEmail1"
                                aria-describedby="emailHelp">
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