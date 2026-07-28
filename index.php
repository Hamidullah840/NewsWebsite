<?php require_once("common/header.php") ?>


<!-- Slider section -->
<div class="container-fluid slider-section">
   <div class="container">
      <div class="row">
         <div class="col slider-body">
            <form action="search.php" class="row justify-content-center">
               <div class="form-group col-md-8">
                  <input type="text" name ="search-term"placeholder="Search.....">
                  <button><i class="fa-solid fa-magnifying-glass"></i></button>
               </div>

            </form>

         </div>
      </div>
   </div>
</div>

<!-- News And Category Section -->

<div class="container">
   <div class="section">
      <h3>Updates</h3>
   </div>
   <div class="row">
      <div class="col-md-2 home-category">
         <div class="cat-header">
            <h3>Categories</h3>
            <span id="toggle"><i class="fa-solid fa-bars"></i></span>
         </div>
         <?php 
         include "db_config.php";

         $cat_sql = "SELECT * FROM categories";
         $result_cat = mysqli_query($conn,$cat_sql);
          ?>

         <ul>
            <?php 
                if(mysqli_num_rows($result_cat))
                {
                  while($cat_row = mysqli_fetch_assoc($result_cat))
                  {
                     echo "<li><a href='news-by-category.php?cat_id={$cat_row['id']}'>{$cat_row['name']}</a></li>";
                  }
                }else{
                      echo "<li><a href=''>NO Category</a></li>";
                }
             ?>
         </ul>
      </div>

      <!-- Toggle menu when page is less then 768px -->

      <script>
         let toggleBtn = document.querySelector("#toggle");
         let categoryBody = document.querySelector(".home-category");

         toggleBtn.addEventListener("click", () => {
            categoryBody.classList.toggle("toggle");
         });
      </script>
     
     <!-- Retrive News -->
      <?php
        if(isset($_GET['page']))
        {
             $page =$_GET['page'];
        }else
        {
         $page = 1;
        }
         $limit = 8;
         $offset =($page -1) * $limit;

      $news_sql = "SELECT p.id AS pid,p.title,p.post,p.date,p.views,p.category_id,p.user_id,p.thumbnail,p.status, c.id AS cid,c.name ,u.user_name,u.id AS uid  FROM posts p JOIN categories c ON p.category_id = c.id JOIN users u ON p.user_id = u.id WHERE p.status = 1 ORDER BY p.id DESC LIMIT {$offset},{$limit}";

      $result_news = mysqli_query($conn, $news_sql);
      ?>

      <div class="col-md-10">
         <div class="row">


            <?php
            if (mysqli_num_rows($result_news) > 0) {
               while ($news_row = mysqli_fetch_assoc($result_news)) {
            ?>
                  <div class="col-md-3">
                     <div class="card home-news">
                        <div class="news-thumb">
                           <a href="news.php?post_id=<?php echo $news_row['pid'] ?>" class="px-0"><img src="assets/images/<?php echo $news_row['thumbnail'] ?>" class="card-img-top" alt="..."></a>
                           <a href="news-by-category.php?cat_id=<?php echo $news_row['cid']; ?>"><?php echo $news_row['name'] ?></a>
                        </div>
                        <div class="card-body">
                           <a href="news.php?post_id=<?php echo $news_row['pid'] ?>"><h5 class="card-title"><?php echo $news_row['title'] ?></h5></a>
                           <p class="card-text"><?php echo mb_substr($news_row['post'], 0, 120); ?>...</p>
                        </div>
                        <div class="card-body">
                           <a href="news-by-author.php?author_id=<?php echo $news_row['uid'] ?>" class="card-link author-post"><?php echo $news_row['user_name'] ?></a>
                           <a href="#" class="card-link"><?php echo explode(" ", $news_row['date'])[0]; ?></a>
                        </div>
                     </div>
                  </div>
               <?php } ?>
               
               <div class="row my-4 ">
                  <div class="col">
                      <ul class="pagination justify-content-center">

                     <?php 
                     $sql_paginate ="SELECT * FROM posts";
                     $paginate_result = mysqli_query($conn,$sql_paginate);
                     $total_records = mysqli_num_rows($paginate_result);

                 
                     $total_pages = ceil($total_records /$limit);

                    if($page > 1){
                echo "<li class='page-item'><a class='page-link' href='index.php?page=".($page-1)."'>Pre</a><li>";
                    }

                     for($i=1; $i<=$total_pages; $i++){
                       echo "<li class='page-item'><a class='page-link' href='index.php?page={$i}'>{$i}</a></li>";
                     }
                   
                     if($total_pages > $page){
                echo "<li class='page-item'><a class='page-link' href='index.php?page=".($page+1)."'>Next</a><li>";
                      
                     }
                      ?>
                    
                        
              
                     </ul>
                  </div>
               </div>

       
      <?php
            } else {
      ?>
         <div class="row">

            <div class="col-12">
               <div class="text-center">
                  <img src="assets/images/4.jpg" width="300px">
                  <h2>NO Updates ,Check Later</h2>

               </div>
            </div>

         </div>
      <?php } ?>



         </div>
      </div>
   </div>

   <div class="section mt-3">
      <h3>AUTHORS</h3>
   </div>
   <?php 
         $author_sql ="SELECT * FROM users ORDER BY id DESC LIMIT 8";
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
   


   </div>
</div>



<?php require_once("common/footer.php") ?>