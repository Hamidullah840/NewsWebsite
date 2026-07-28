<?php

use Dom\Mysql;

 require_once("common/header.php") ?>
<div class="container my-3">
    <div class="row">
    
    <?php 
    include("db_config.php");
     if(isset($_GET['page']))
        {
             $page =$_GET['page'];
        }else
        {
         $page = 1;
        }
         $limit = 8;
         $offset =($page -1) * $limit;
        
         $search_term =$_GET['search_term'];
         $sql="SELECT p.*,c.*,u.*,p.id AS pid,c.id AS cid,u.id AS uid  FROM posts p JOIN categories c ON  p.category_id = c.id JOIN users u ON  p.user_id = u.id where title LIKE '%{$search_term}%'";
         $result = mysqli_query($conn,$sql);
     
     ?>

        <!-- All news -->
        <div class="col-md-9">
            <h1>Keyword:<strong><u><?php echo $search_term; ?></u></strong></h1><hr>

                <?php 
                if(mysqli_num_rows($result)> 0){
                    while($row = mysqli_fetch_assoc($result))
                    {
                ?>

            <div class="card mb-3">
                <div class="row g-0">
                    <div class="col-md-4">
                        <div class="all-news-thumb">
                            <a href="news.php?post_id=<?php echo $row['pid']; ?>"> <img src="assets/images/<?php echo $row['thumbnail'];?>" class="img-fluid rounded-start" alt="..."></a>
                        </div>

                    </div>

                    <div class="col-md-8 position-relative">
                        <div class="card-body">
                            <a href="news.php?post_id=<?php echo $row['pid']; ?>" class="news-title"><h3 class="card-title"><?php echo $row['title']; ?></h3>
                            </a>
                            <p class="card-text"><?php echo mb_substr($row['post'],0,300);?>...</p>

                            <div class="all-news-footer">
                                <a href=""><i class="fa-solid fa-user-pen me-2 "></i><?php echo $row['user_name']; ?></a>
                                <a href=""><i class="fa-solid fa-calendar-days me-2"></i><?php echo date("F,d,y",strtotime($row['date'])) ?></a>
                                <span><i class="fa-solid fa-eye me-2"></i><?php echo $row['views'];?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php }
            }else{
                echo "NO Records Found!";
            } ?>



                <div class="row my-4 ">
                  <div class="col">
                      <ul class="pagination justify-content-center">

                     <?php 
                     $sql_paginate ="SELECT * FROM posts where title LIKE '%{$_GET['search_term']}%'";
                     $paginate_result = mysqli_query($conn,$sql_paginate);
                     $total_records = mysqli_num_rows($paginate_result);

                 
                     $total_pages = ceil($total_records /$limit);

                    if($page > 1){
                echo "<li class='page-item'><a class='page-link' href='search.php?search_term=$cat_id&page=".($page-1)."'>Pre</a><li>";
                    }

                     for($i=1; $i<=$total_pages; $i++){
                       echo "<li class='page-item'><a class='page-link' href='search.php?search_term=$cat_id&page={$i}'>{$i}</a></li>";
                     }
                   
                     if($total_pages > $page){
                echo "<li class='page-item'><a class='page-link' href='search.php?search_term=$cat_id&page=".($page+1)."'>Next</a><li>";
                      
                     }
                      ?>
                     
              
                     </ul>
                  </div>
               </div>

        </div>
    
        <!-- sidebar -->


</div>

<?php require_once("common/footer.php") ?>