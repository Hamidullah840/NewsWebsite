<?php
 include_once("common/header.php") ?>
<div class="row my-4">
    <div class="col">
        <div>
            <div class="card">
                <!-- card header-->

                <div class="card-header">
                    <h3 class="float-start">All Categories</h3>
                    <a href="add-category.php" class="btn btn-primary float-end">Add Category</a>
                </div>

                <!-- card body-->
                <div class="card-body">
                   <div class="table-responsive">
                    <table class="table">
                        <thead class="table-dark">
                            <tr>
                                <th>Id</th>
                                <th>Category Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Retrive Category -->
                            <?php 
                            include "../db_config.php";
                             $cat_sql = "SELECT * FROM categories";
                             $cat_result = mysqli_query($conn,$cat_sql);
                            
                            ?>
                            <?php 
                            if(mysqli_num_rows($cat_result)> 0)
                            {
                                while($cat_row = mysqli_fetch_assoc($cat_result)){

                                
                            
                             ?>
                            <tr>
                                <td><?php echo $cat_row['id'] ?></td>
                                <td><?php echo $cat_row['name'] ?></td>
                                <td>
                                    <a href="delete-category.php?id=<?php echo $cat_row['id']; ?>" class="btn btn-sm  btn-danger"><i class="fa-solid fa-trash"></i></a>
                                    <a href="edit-category.php?id=<?php echo $cat_row['id']; ?>" class="btn btn-sm  btn-warning"><i class="fa-solid fa-pen-to-square"></i></a>
                                </td>
                            </tr>
                            <?php }
                            }else
                            {
                                echo "NO Record Found!";
                            }
                             ?>


                        </tbody>
                    </table>
                   </div>
                </div>




            </div>
        </div>
    </div>
</div>
<?php include_once("common/footer.php") ?>