<?php include_once("common/header.php") ?>

<?php 
   if(isset($_POST['add-post']))
   {
    include("../db_config.php");

    $title = $_POST['title'];
    $category = $_POST['category'];
    $post = $_POST['post'];

    $thumb = $_FILES['thumbnail']['name'];
    $ext = strtolower(pathinfo($thumb,PATHINFO_EXTENSION));
    $size = $_FILES['thumbnail']['size'] /1024;
    $valid_ext = ['png','jpg','jpeg'];
    $new_name = time() . "." . $ext;

    if(in_array($ext,$valid_ext))
    {
        if($size > 2048)
        {
             $msg = "<div class='alert alert-danger mt-2'>Thumbnail size must be not greater than 2MB</div>";
        }else
        {
            if(move_uploaded_file($_FILES['thumbnail']['tmp_name'],"../assets/images/$new_name"))
            {
                $sql = "INSERT INTO posts (title , post , category_id , user_id, thumbnail)VALUES('{$title}','{$post}',{$category},{$_POST['author']},'{$new_name}')";
                
               

                if(mysqli_query($conn,$sql))
                {  
                    $msg = "<div class='alert alert-success mt-2' >Post added successfully!</div>";
                }else
                {
                    $msg = "<div class='alert alert-danger mt-2'>Internal Error!</div>";
                }
            }
        }

    }else
    {
        $msg = "<div class='alert alert-danger mt-2'>Invalid file type Please select (png,jpg,jpeg)</div>";

    }
   }

?>


<div class="row my-4">
    <div class="col">
        <div>
            <div class="card">
                <!-- card header-->

                <div class="card-header">
                    <h3 class="float-start">Add Posts</h3>
                </div>


                <!-- card body-->
                <div class="card-body">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" class="row" onsubmit="return validate()" method="POST" enctype="multipart/form-data">
                        <div class="form-group col-md-4">
                            <label for="">Title</label>
                            <input type="text" name="title" id="title" class="form-control validate">
                            <small></small>
                        </div>
                        
                                     <div class="form-group col-md-4 mt-4 ">
                                          <label for="">Select Category</label>
                                             <select name="category" class="form-control validate" id="category ">
                                                   <option value="">Select Category</option>
                                                     <?php 
                                                     include "../db_config.php";
                                                      $cat_sql = "SELECT * FROM categories";
                                                      $cat_result = mysqli_query($conn,$cat_sql);
                        
                                                      if(mysqli_num_rows($cat_result)> 0 )
                                                      {
                                                        while($cat_row = mysqli_fetch_assoc($cat_result))
                                                        {
                                                          echo "<option value ='{$cat_row['id']}'>{$cat_row['name']}</option>";
                                                         } }else
                                                          {
                                                           echo "<option>No Record Found!</option>";
                                                          }
                                                     ?>
                                              </select>
                                             <small></small>
                                        </div>


                                          <div class="form-group col-md-4 mt-4 ">
                                          <label for="">Select Author</label>
                                             <select name="author" class="form-control validate" id="author ">
                                                   <option value="">Select Author</option>
                                                     <?php 
                                                     include "../db_config.php";
                                                      $user_sql = "SELECT * FROM users";
                                                      $user_result = mysqli_query($conn,$user_sql);
                        
                                                      if(mysqli_num_rows($user_result)> 0 )
                                                      {
                                                        while($user_row = mysqli_fetch_assoc($user_result))
                                                        {
                                                          echo "<option value ='{$user_row['id']}'>{$user_row['user_name']}</option>";
                                                         } }else
                                                          {
                                                           echo "<option>No Record Found!</option>";
                                                          }
                                                     ?>
                                              </select>
                                             <small></small>
                                        </div>

                            <div class="form-group col-md-12">
                            <label for="">Post</label>
                            <textarea name="post" id="post" rows="6" class="form-control validate"></textarea>
                            <small></small>
                        </div>
                        
                        <div class="form-group col-md-12">
                            <label for="">Thumbnail</label>
                            <input type="file" class="form-control validate" name="thumbnail" id="thumbnail">
                            <small></small>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <button class="btn btn-sm btn-primary mt-4" name="add-post">Add Post</button>
                        </div>

                    </form>
                    <?php if(isset($msg)) echo $msg ?>
                </div>
                  

            </div>
        </div>
    </div>
</div>

<script>
    const inputs = document.querySelectorAll(".validate");
    const small = document.querySelectorAll("small");

    let validate = ()=>{
        if(inputs[0].value == "")
    {   
        small[0].style.padding = "0 5px";
        small[0].innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Post title is required!";
        return false;

    }else if(inputs[1].value == "")
    {
      small[0].style.padding = "0 0px";
      small[0].innerHTML = "";

      small[1].style.padding = "0 5px";
      small[1].innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Post Category is required!";
      return false;
    }else if(inputs[2].value == "")
    {
      small[1].style.padding = "0 0px";
      small[1].innerHTML = "";

      small[2].style.padding = "0 5px";
      small[2].innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Post is required!";
      return false;

    }else if(inputs[3].value == "")
    {
      small[2].style.padding = "0 0px";
      small[2].innerHTML = "";

      small[3].style.padding = "0 5px";
      small[3].innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Post Thumbnail is required!";
      return false;

    }
    }

</script>
<?php include_once("common/footer.php") ?>