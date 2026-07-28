<?php

 require_once("common/header.php") ?>
<div class="container my-3">
    <div class="row">


    <?php 
    include("db_config.php");
    $post_id = $_GET['post_id'];
    $sql = "SELECT * FROM posts p JOIN users u ON p.user_id =u.id  WHERE p.id={$post_id}";
    $result = mysqli_query($conn,$sql);

    $row = mysqli_fetch_assoc($result);

    $update_views ="UPDATE posts SET views = views+1 where id ={$post_id}";
    mysqli_query($conn,$update_views);
    ?>

        <!-- All news -->
        <div class="col-md-9">
            <div class="card mb-3">
                <div class="row g-0 news-page">
                    <div class="col-md-12">
                        <div class="sidebar-img">
                            <a href=""> <img src="assets/images/<?php echo $row['thumbnail'];?>" class="img-fluid rounded-start" alt="..."></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-3 mb-3">
                <div class="row g-0 news-page">
                    <div class="col-md-12">
                        <div class="">
                            <h1><?php echo $row['title']; ?></h1>
                            <div class="header-details">
                                <small><i class="fa-solid fa-user-pen me-2 "></i><?php echo $row['user_name']; ?></small>
                                <small class="mx-2"><i class="fa-solid fa-calendar-days me-2"></i><?php echo date("F d,Y",strtotime($row['date'])); ?></small>
                                <small><i class="fa-solid fa-eye me-2"></i><?php echo $row['views']; ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                   <div class="card p-3 mb-3">
                <div class="row g-0 news-page">
                    <div class="col-md-12">
                    <p><?php echo $row['post'];?></p>
                    </div>
                </div>
            </div>



        </div>

           <!-- sidebar -->
        <div class="col-md-3">
            <h4>Latest News</h4><hr>

            <?php 
                  $latest_post = "SELECT * FROM posts ORDER BY id DESC limit 12";
                  $latest_post_result = mysqli_query($conn,$latest_post);

                  if(mysqli_num_rows($latest_post_result) >0){

                    while($latest_row = mysqli_fetch_assoc($latest_post_result)){

             ?>

           <div class="card mb-3">
                <div class="row g-0">

                    <div class="col-md-4">
                        <div class="sidebar-img">
                            <a href=""> <img src="assets/images/<?php echo $latest_row['thumbnail']; ?>" class="img-fluid rounded-start" alt="..."></a>
                        </div>

                    </div>

                    <div class="col-md-8 position-relative">
                        <div class="card-body">
                            <a href="news.php?post_id=<?php echo $latest_row['id']; ?>" class="news-title"><?php echo $latest_row['title']; ?></a>

                            <div class="sidebar-time mt-2">
                            <span><i class="fa-solid fa-user-pen me-2 "></i><?php echo date("F,d,Y",strtotime($latest_row['date'])) ?></span>
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>
             
            <?php }}
            else{
                echo "NO found Records!";

            }
             ?>

            <div class="row sidebar-category my-5">
                <div class="col">
                    <h4>Categories</h4><hr>
                     <ul>
             <?php 
                  $all_cat = "SELECT * FROM categories";
                  $all_cat_result = mysqli_query($conn,$all_cat);

                  if(mysqli_num_rows($all_cat_result) >0){

                    while($all_cat_row = mysqli_fetch_assoc($all_cat_result)){

                       echo "<li><a href=''>{$all_cat_row['name']}</a></li>";


                    }}
                    else{
                        echo "NO Category!";
                    }
             ?>
                        

                    </ul>
                </div>
            </div>



        </div>
    </div>
</div>

<?php require_once("common/footer.php") ?>