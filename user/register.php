<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include("common/links.php") ?>
    <title>Register User</title>
</head>
<body>
    <?php 
    include "../db_config.php";
    if(isset($_POST['reg-btn']))
    {
        $user_name = $_POST['user_name'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $password = md5($_POST['password']);
        $fb = $_POST['fb'];
        $instagram = $_POST['instagram'];
        $twitter = $_POST['twitter'];

     $picture = $_FILES['picture']['name'];
    $ext = strtolower(pathinfo($picture,PATHINFO_EXTENSION));
    $size = $_FILES['picture']['size'] /1024;
    $valid_ext = ['png','jpg','jpeg'];
    $new_name = time() . "." . $ext;

    if(in_array($ext,$valid_ext))
    {
        if($size > 2048)
        {
             $msg = "<div class='alert alert-danger mt-2'>Picture size must be not greater than 2MB</div>";
        }else
        {
            if(move_uploaded_file($_FILES['picture']['tmp_name'],"../assets/images/$new_name"))
            {
                $sql = "INSERT INTO users (user_name, gender ,email, password,fb,instagram,twitter,picture)VALUES('{$user_name}','{$gender}','{$password}','{$email}','{$fb}','{$instagram}','{$twitter}','{$new_name}')";
                
                if(mysqli_query($conn,$sql))
                {  
                  header("Location: {$URL}/user/pending.php");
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
    <div class="container my-3">
        <div class="card p-3">
            <h3>SignUp</h3>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" onsubmit="return validate()" method="POST" enctype="multipart/form-data" class="row">
            <div class="form-group col-md-6">
                <input type="text" class="form-control" name="user_name" id="user_name" placeholder="Enter your name">
                <small></small>
            </div>

            <div class="form-group col-md-6">
                <select name="gender" class="form-control" id="gender">
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Custom">Custom</option>
                </select>
                <small></small>
            </div>

             <div class="form-group col-md-6">
                <input type="email" class="form-control" name="email" id="email" placeholder="Enter your Email">
                <small></small>
            </div>

             <div class="form-group col-md-6">
                <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password">
                <small></small>
            </div>

             <div class="form-group col-md-6">
                <input type="password" class="form-control" name="cpassword" id="cpassword" placeholder="Enter your confirm password">
                <small></small>
            </div>

             <div class="form-group col-md-6">
                <input type="text" class="form-control" name="fb" id="fb" placeholder="Enter your facebook ">
                <small></small>
            </div>

             <div class="form-group col-md-6">
                <input type="text" class="form-control" name="instagram" id="instagram" placeholder="Enter your instagram">
                <small></small>
            </div>

             <div class="form-group col-md-6">
                <input type="text" class="form-control" name="twitter" id="twitter" placeholder="Enter your twitter">
                <small></small>
            </div>

             <div class="form-group col-md-12">
                <input type="file" class="form-control" name="picture" id="picture">
                <small></small>
            </div>

             <div class="form-group col-md-6">
                <button name="reg-btn" class="btn btn-sm btn-outline-primary">Register</button>
            </div>

        </form>
        </div>
    </div>

    <script>
        const validate = ()=>{
         const input = document.querySelectorAll(".form-control");
         if(input[0].value ==="")
        {
            input[0].nextElementSibling.innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Username is required!";
            input[0].nextElementSibling.style.padding = "0 5px";
            return false;
        }else if(input[1].value == "")
        {
            input[0].nextElementSibling.innerHTML = "";
            input[0].nextElementSibling.style.padding = "0px";

            input[1].nextElementSibling.innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Gender is required!";
            input[1].nextElementSibling.style.padding = "0 5px";
            return false;
        }else if(input[2].value == "")
        {
            input[1].nextElementSibling.innerHTML = "";
            input[1].nextElementSibling.style.padding = "0px";

            input[2].nextElementSibling.innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Email is required!";
            input[2].nextElementSibling.style.padding = "0 5px";
            return false;
        }else if(input[3].value == "")
        {
            input[2].nextElementSibling.innerHTML = "";
            input[2].nextElementSibling.style.padding = "0px";

            input[3].nextElementSibling.innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Password is required!";
            input[3].nextElementSibling.style.padding = "0 5px";
            return false;
        }else if(input[4].value == "")
        {
            input[3].nextElementSibling.innerHTML = "";
            input[3].nextElementSibling.style.padding = "0px";

            input[4].nextElementSibling.innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Confirm Password is required!";
            input[4].nextElementSibling.style.padding = "0 5px";
            return false;
        }else if(input[3].value !== input[4].value)
        {
            input[4].nextElementSibling.innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Password didn't match!";
            input[4].nextElementSibling.style.padding = "0 5px";
        
        }else if(input[5].value == "")
        {
            input[4].nextElementSibling.innerHTML = "";
            input[4].nextElementSibling.style.padding = "0px";

            input[5].nextElementSibling.innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>Facebook is required!";
            input[5].nextElementSibling.style.padding = "0 5px";
            return false;
        }else if(input[6].value == "")
        {
            input[5].nextElementSibling.innerHTML = "";
            input[5].nextElementSibling.style.padding = "0px";

            input[6].nextElementSibling.innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>instagram is required!";
            input[6].nextElementSibling.style.padding = "0 5px";
            return false;
        }else if(input[7].value == "")
        {
            input[6].nextElementSibling.innerHTML = "";
            input[6].nextElementSibling.style.padding = "0px";

            input[7].nextElementSibling.innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>twitter is required!";
            input[7].nextElementSibling.style.padding = "0 5px";
            return false;
        }else if(input[8].value == "")
        {
            input[7].nextElementSibling.innerHTML = "";
            input[7].nextElementSibling.style.padding = "0px";

            input[8].nextElementSibling.innerHTML = "<i class='fa-solid fa-circle-info me-1'></i>picture  is required!";
            input[8].nextElementSibling.style.padding = "0 5px";
            return false;
        }
        }
    </script>
    
</body>
</html>