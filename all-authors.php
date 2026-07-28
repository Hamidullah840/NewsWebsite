<?php require_once("common/header.php") ?>


<div class="section mt-3">
      <h3>OUR AUTHORS</h3>
   </div>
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

         $author_sql ="SELECT * FROM users ORDER BY id DESC LIMIT {$offset},{$limit}";
         $author_result = mysqli_query($conn,$author_sql)
    ?>

   <div class="row mb-4" style="margin-top:100px;">
      <?php 
           if(mysqli_num_rows($author_result) >0)
           {
             while($author_row = mysqli_fetch_assoc($author_result))
             {
      ?>
      <div class="col-3 md-2">
         <div class="cus-card author-section">

            <div class="card">
               <div class="author-thumb">
                  <img src="assets/images/<?php echo $author_row['picture'] ?>" class="card-img-top" alt="...">
               </div>
               <div class="card-body mt-5">
                  <a href="">
                     <h5 class="card-title"><?php echo $author_row['user_name'] ?></h5>
                  </a>
                  <a href="mailto:ahmad@gmail.com">
                     <p class="card-text my-2"><?php echo $author_row['email'] ?></p>
                  </a>

                  <div class="social-links">
                     <a href="<?php echo $author_row['fb']; ?>"><i class="fa-brands fa-facebook"></i></a>
                     <a href="<?php echo $author_row['instagram']; ?>"><i class="fa-brands fa-instagram"></i></a>
                     <a href="<?php echo $author_row['twitter']; ?>"><i class="fa-brands fa-twitter"></i></a>
                  </div>
               </div>
            </div>
         </div>
      </div>
         <?php }}else{ ?>

            <?php } ?>
      </div>



   
        <div class="row my-4 ">
                  <div class="col">
                      <ul class="pagination justify-content-center">

                     <?php 
                     $sql_paginate ="SELECT * FROM users";
                     $paginate_result = mysqli_query($conn,$sql_paginate);
                     $total_records = mysqli_num_rows($paginate_result);

                 
                     $total_pages = ceil($total_records /$limit);

                    if($page > 1){
                echo "<li class='page-item'><a class='page-link' href='all-authors.php?page=".($page-1)."'>Pre</a><li>";
                    }

                     for($i=1; $i<=$total_pages; $i++){
                       echo "<li class='page-item'><a class='page-link' href='all-authors.php?page={$i}'>{$i}</a></li>";
                     }
                   
                     if($total_pages > $page){
                echo "<li class='page-item'><a class='page-link' href='all-authors.php?page=".($page+1)."'>Next</a><li>";
                      
                     }
                      ?>
                    
                        
              
                     </ul>
                  </div>
               </div>
</div>



<?php require_once("common/footer.php") ?>