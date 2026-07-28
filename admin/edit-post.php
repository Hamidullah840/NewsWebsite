<?php include_once("common/header.php") ?>

<?php

if (isset($_POST['update-btn'])) {
    $postid = $_POST['postid'];
    $title = $_POST['title'];
    $category = $_POST['category'];
    $post = $_POST['post'];

    if ($_FILES['new-thumbnail']['name'] == "") 
    {
        $thumbnail = $_POST['old-thumbnail'];
    } else 
    {
        $new_thumbnail = $_FILES['new-thumbnail']['name'];
        $ext = strtolower(pathinfo($new_thumbnail, PATHINFO_EXTENSION));
        $size = $_FILES['new-thumbnail']['size'] / 1024;
        $valide_ext = ['png', 'jpg', 'jpeg'];

        $thumbnail = time() . "." . $ext;
        if (in_array($ext, $valide_ext))
         {

            if ($size > 2048) 
            {
                $msg = "<div class = 'alert alert-danger mt-3'>Image size must be not greater than 2MB</div>";
            } else
             {
                if (move_uploaded_file($_FILES['new-thumbnail']['tmp_name'], "../assets/images/$thumbnail")) 
                {
                    $msg = "<div class = 'alert alert-success mt-3'>Updated Successfully!</div>";
                } else 
                {
                    $msg = "<div class = 'alert alert-danger mt-3'>Internal Error!</div>";
                }
            }
        } else 
        {
            $msg = "<div class = 'alert alert-danger mt-3'> Invalid file extention lease select (png,jpg,jpeg)</div>";
        }
    }
    //update query 
    $sql = "UPDATE posts SET title = '{$title}',category_id = {$category}, post = '{$post}',thumbnail = '{$thumbnail}' WHERE id = {$postid}";

    if (mysqli_query($conn, $sql))
     {
        $msg = "<div class = 'alert alert-success mt-3'>Record Updated Successfully!!</div>";
        header("Location: {$URL}/admin/posts.php");
    } else 
    {
        $msg = "<div class = 'alert alert-danger mt-3'>File Could'n Updateded!</div>";
    }
}

if (isset($_GET['id']))
 {

    $sql = "SELECT * FROM posts WHERE id = {$_GET['id']}";
    $result = mysqli_query($conn, $sql);

    $row = mysqli_fetch_assoc($result);
}

?>
<div class="row my-4">
    <div class="col">
        <div>
            <div class="card">
                <!-- card header-->

                <div class="card-header">
                    <h3 class="float-start">Update Posts</h3>
                </div>


                <!-- card body-->
                <div class="card-body">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" class="row" method="POST" enctype="multipart/form-data" onsubmit="return validate()">
                        <div class="form-group col-md-6">
                            <label for="">Title</label>
                            <input type="hidden" name="postid" value="<?php echo $row['id']; ?>">
                            <input type="text" name="title" id="title" class="form-control validate" value="<?php echo $row['title']; ?>">
                            <small></small>
                        </div>

                        <div class="form-group col-md-6 mt-4">
                            <label for="">Select Category</label>
                            <select name="category" class="form-control validate" id="category">
                                <option value="">Select Category</option>
                                <?php
                                include "../db_config.php";
                                $cat_sql = "SELECT * FROM categories";
                                $cat_result = mysqli_query($conn, $cat_sql);

                                if (mysqli_num_rows($cat_result) > 0)
                                 {
                                    while ($cat_row = mysqli_fetch_assoc($cat_result))
                                     {
                                        if ($row['category_id'] == $cat_row['id']) {
                                            $selected = "selected";
                                        } else
                                         {
                                            $selected = "";
                                        }
                                        echo "<option {$selected} value='{$cat_row['id']}'>{$cat_row['name']}</option>";
                                    }
                                } else
                                 {
                                    echo "<option>No Record Found!</option>";
                                }
                                ?>
                            </select>
                            <small></small>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="">Post</label>
                            <textarea name="post" id="post" rows="8" class="form-control validate"><?php echo $row['post']; ?></textarea>
                            <small></small>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="">Thumbnail</label>

                            <!--new image -->
                            <input type="file" class="form-control validate" name="new-thumbnail" id="new-thumbnail">

                            <!-- old thumbnail -->
                            <input type="hidden" class="form-control validate" name="old-thumbnail" id="old-thumbnail" value="<?php echo $row['thumbnail'] ?>">

                            <!-- show image-->
                            <img class="img-thumbnail mt-3" src="../assets/images/<?php echo $row['thumbnail']; ?>" width="100px" alt="">
                            <small></small>
                        </div>

                        <div class="form-group col-md-6">
                            <button class="btn btn-sm btn-success mt-4" name="update-btn">Update Post</button>
                        </div>

                    </form>
                    <?php if (isset($msg)) echo $msg; ?>
                </div>


            </div>
        </div>
    </div>
</div>

<script>
    const inputs = document.querySelectorAll(".validate");
    const small = document.querySelectorAll("small");

    let validate = () => {
        if (inputs[0].value == "") {
            small[0].style.padding = "0 5px";
            small[0].innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Post title is required!";
            return false;

        } else if (inputs[1].value == "") {
            small[0].style.padding = "0 0px";
            small[0].innerHTML = "";

            small[1].style.padding = "0 5px";
            small[1].innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Post Category is required!";
            return false;
        } else if (inputs[2].value == "") {
            small[1].style.padding = "0 0px";
            small[1].innerHTML = "";

            small[2].style.padding = "0 5px";
            small[2].innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Post is required!";
            return false;

        } else if (inputs[3].value == "") {
            small[2].style.padding = "0 0px";
            small[2].innerHTML = "";

            small[3].style.padding = "0 5px";
            small[3].innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Post Thumbnail is required!";
            return false;

        }
    }
</script>
<?php include_once("common/footer.php") ?>