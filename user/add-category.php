<?php include_once("common/header.php") ?>
<div class="row my-4">
    <div class="col">
        <div>
            <div class="card">
                <!-- card header-->

                <div class="card-header">
                    <h3 class="float-start">Add Category</h3>
                </div>

                <?php 
                if(isset($_POST['add-category']))
                {
                    $cat_name = $_POST['category_name'];

                    $sql = "INSERT INTO categories(name)VALUES('{$cat_name}')";

                    if(mysqli_query($conn,$sql))
                    {
                        header("Location: {$URL}/user/categories.php");
                    }
                }


                
                ?>


                <!-- card body-->
                <div class="card-body">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" onsubmit="return validate()" method="POST" class="row align-items-end">
                        <div class="form-group col-md-6">
                            <label for="">Category Name</label>
                            <input type="text" name="category_name" id="title" class="form-control validate">
                            <small></small>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <button class="btn btn-sm btn-primary mt-4" name="add-category">Add Category</button>
                        </div>

                    </form>
                </div>
                  

            </div>
        </div>
    </div>
</div>
<script>
    const validate = ()=>{

    const inputs = document.querySelectorAll(".validate");
    const small = document.querySelectorAll("small");

     if(inputs[0].value == "")
    {   
        small[0].style.padding = "0 5px";
        small[0].innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Category  is required!";
        return false;
    }else
    {
          small[0].style.padding = "0 0px";
        small[0].innerHTML = "";
    }
    }
</script>
<?php include_once("common/footer.php") ?>