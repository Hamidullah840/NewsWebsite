<?php
 session_start();
 include "../db_config.php";
 if(isset($_SESSION['admin_id'])){

     header("Location: {$URL}/admin/dashboard.php");
 }
      
      ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>NEWS SITE</title>

    <!-- Include links file -->

    <!-- Boostrap link-->
    <link rel="stylesheet" href="../assets/css/bootstrap.css">

    <!-- fontawsome  link-->
    <link rel="stylesheet" href="../assets/css/all.css">

    <!-- custome link link-->

    <link rel="stylesheet" href="../assets/css/style.css">

    <title>NEWS SITE</title>

</head>

<body class="login-body">

   <?php 
      
       if(isset($_POST['login-btn']))
       {
        $email = $_POST['email'];
        $password =$_POST['password'];

        $sql = "SELECT * FROM admin WHERE  email ='{$email}'";
        $result = mysqli_query($conn,$sql);

        if(mysqli_num_rows($result)== 1)
        {
            $row = mysqli_fetch_assoc($result);

            if($password == $row['password'])
            {
                 if($row['status']==1)
                 {
                 $_SESSION['admin_id'] = $row['id'];
                 $_SESSION['admin_name'] = $row['user_name'];
                 $_SESSION['gender'] = $row['gender'];
                 $_SESSION['email'] = $row['email'];
                 $_SESSION['picture'] = $row['picture'];

                  header("Location: {$URL}/admin/dashboard.php");
                

                 }else
                {
                     $msg = "<div class='alert alert-danger py-2 mt-3'>Your account has been disabled Contuct Admin!</div>";
                }
                 
            }else
            {    
                 $msg = "<div class='alert alert-danger py-2 mt-3'>Incorrect Password!</div>";
            }
           
        }else
        {   
            $msg = "<div class='alert alert-danger py-2 mt-3'>Incorrect Email!</div>";
        }
       }
    ?>




    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="cus-card">

                    <h2 class="text-center">Login Admin</h2>


                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" onsubmit="return validate()" method="POST">
                        <div class="form-group mb-4">
                            <label for="email">Email</label>
                            <input  type="email" id ="email" class="form-control" name="email">
                            <small class ="text-danger"id="email-error"></small>
                        </div>

                        <div class="form-group mb-4">
                            <label for="password">Password</label>
                            <input  type="password" id ="password" class="form-control" name="password">
                            <small  class ="text-danger" id="password-error"></small>
                        </div>

                        <div class="form-group mb-4">
                            <button class="btn btn-outline-primary mt-2" name="login-btn">Login</button>
                            
                        </div>

                        <div class="text-center">
                          <a href="../index.php" class="badge bg-info text-decoration-none text-white">Back to home</a>
                        </div>
                        <?php if(isset($msg)) echo $msg; ?>
               
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        const validate = ()=>{
            const email = document.querySelector("#email");
            const password = document.querySelector("#password");
            const emailError = document.querySelector("#email-error");
            const passwordError = document.querySelector("#password-error");
        
            //check for value
            if(email.value==="")
        {
            emailError.innerText = "Email field is required!";
            return false;
        }else if(password.value==="")
        {    
            emailError.innerText = "";
            passwordError.innerText = "Password field is required!";
            return false;
        }
        }
    </script>




    <!-- Bootstrap js -->
    <script src="../assets/js/bootstrap.bundle.js"></script>

    <!-- custom js -->

    <script src="../assets/js/app.js"></script>
</body>

</html>