<?php include_once("common/header.php") ?>
<div class="row my-4">
    <div class="col">
        <div>
            <div class="card">
                <!-- card header-->

                <div class="card-header">
                    <h3 class="float-start">All Posts</h3>
                    <a href="add-post.php" class="btn btn-primary float-end">Add Post</a>
                </div>

                <?php 
                include "../db_config.php";
                $post_sql = "SELECT *,posts.id AS postid,c.id AS cid,posts.status AS pstatus  FROM posts  JOIN categories c ON posts.category_id = c.id";
                $result_sql = mysqli_query($conn,$post_sql);
                 ?>
                <!-- card body-->
                <div class="card-body">
                   <div class="table-responsive">
                    <table class="table">
                        <thead class="table-dark">
                            <tr>
                                <th>Id</th>
                                <th>Title</th>
                                <th>Date</th>
                                <th>Views</th>
                                <th>Category</th>
                                <th>Thumbnail</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(mysqli_num_rows($result_sql)>0)
                            {
                                while($post_row = mysqli_fetch_assoc($result_sql)){
                             ?>
                            <tr>
                                <td><?php echo $post_row['id']; ?></td>
                                <td><?php echo $post_row['title']; ?></td>
                                <td><?php echo date("F d,Y ",strtotime($post_row['date'])) ?></td>
                                <td><?php echo $post_row['views']; ?></td>
                                <td><?php echo $post_row['name']; ?></td>
                                <td><img src="../assets/images/<?php echo $post_row['thumbnail']; ?>" width="80px"></td>
                                <td>
                                    <a href="delete-post.php?id=<?php echo $post_row['postid']; ?>" class="btn btn-sm  btn-danger"><i class="fa-solid fa-trash"></i></a>
                                    <a href="edit-post.php?id=<?php echo $post_row['postid']; ?>" class="btn btn-sm  btn-warning"><i class="fa-solid fa-pen-to-square"></i></a>

                                    <?php 
                                          if($post_row['pstatus'] == 1)
                                          {
                                        echo "<a href='approve-post.php?postid= {$post_row['postid']}&status=0' class='btn btn-sm btn-success'><i class='fa-solid fa-toggle-on'></i></a>";
                                          }else
                                          {
                                              echo "<a href='approve-post.php?postid= {$post_row['postid']}&status=1' class='btn btn-sm btn-danger'><i class='fa-solid fa-toggle-off'></i></a>";
                                          }
                                     ?>
                                  
                                </td>
                            </tr>
                            <?php }}else
                            {
                                   echo "No Record Founds!";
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